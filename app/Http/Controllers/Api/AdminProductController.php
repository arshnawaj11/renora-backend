<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSize;
use App\Models\ProductColor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'drop_id' => 'nullable|exists:drops,id',
            'size_guide_group_id' => 'nullable|exists:size_guide_groups,id',
            'status' => 'required|in:0,1',
            'featured' => 'required|in:0,1',

            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',

            'sizes' => 'required|array|min:1',
            'sizes.*.size' => 'required|string|max:20',
            'sizes.*.stock' => 'required|integer|min:0',

            'colors' => 'nullable|array',
            'colors.*' => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $product = Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . time(),
            'description' => $request->description,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'category_id' => $request->category_id,
            'drop_id' => $request->drop_id ?: null,
            'size_guide_group_id' => $request->size_guide_group_id ?: null,
            'status' => $request->status,
            'is_featured' => $request->featured,
            'main_image' => null,
        ]);

        $firstImagePath = null;

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $imagePath = $file->store('products', 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $imagePath,
                ]);

                if (!$firstImagePath) {
                    $firstImagePath = $imagePath;
                }
            }
        }

        if ($firstImagePath) {
            $product->update([
                'main_image' => $firstImagePath,
            ]);
        }

        foreach ($request->sizes as $sizeData) {
            ProductSize::create([
                'product_id' => $product->id,
                'size' => $sizeData['size'],
                'stock' => $sizeData['stock'],
            ]);
        }

        if ($request->has('colors')) {
            foreach ($request->colors as $color) {
                if (!empty($color)) {
                    ProductColor::create([
                        'product_id' => $product->id,
                        'color' => $color,
                    ]);
                }
            }
        }

        return response()->json([
            'message' => 'Product created successfully',
            'product' => $product->fresh()->load(
                'images',
                'sizes',
                'colors',
                'category',
                'drop',
                'sizeGuide.rows'
            )
        ], 201);
    }

    public function show($id)
    {
        $product = Product::with([
            'images',
            'sizes',
            'colors',
            'category',
            'drop',
            'sizeGuide.rows'
        ])->findOrFail($id);

        return response()->json([
            'product' => $product
        ]);
    }

    public function update(Request $request, $id)
    {
        $product = Product::with(['images', 'sizes', 'colors'])->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'drop_id' => 'nullable|exists:drops,id',
            'size_guide_group_id' => 'nullable|exists:size_guide_groups,id',
            'status' => 'required|in:0,1',
            'featured' => 'required|in:0,1',

            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',

            'sizes' => 'required|array|min:1',
            'sizes.*.size' => 'required|string|max:20',
            'sizes.*.stock' => 'required|integer|min:0',

            'colors' => 'nullable|array',
            'colors.*' => 'nullable|string|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $product->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . $product->id,
            'description' => $request->description,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'category_id' => $request->category_id,
            'drop_id' => $request->drop_id ?: null,
            'size_guide_group_id' => $request->size_guide_group_id ?: null,
            'status' => $request->status,
            'is_featured' => $request->featured,
        ]);

        ProductSize::where('product_id', $product->id)->delete();

        foreach ($request->sizes as $sizeData) {
            ProductSize::create([
                'product_id' => $product->id,
                'size' => $sizeData['size'],
                'stock' => $sizeData['stock'],
            ]);
        }

        ProductColor::where('product_id', $product->id)->delete();

        if ($request->has('colors')) {
            foreach ($request->colors as $color) {
                if (!empty($color)) {
                    ProductColor::create([
                        'product_id' => $product->id,
                        'color' => $color,
                    ]);
                }
            }
        }

        $firstNewImagePath = null;

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $imagePath = $file->store('products', 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $imagePath,
                ]);

                if (!$firstNewImagePath) {
                    $firstNewImagePath = $imagePath;
                }
            }
        }

        if ($firstNewImagePath) {
            $product->update([
                'main_image' => $firstNewImagePath,
            ]);
        } else {
            $firstExistingImage = ProductImage::where('product_id', $product->id)->first();

            if ($firstExistingImage && !$product->main_image) {
                $product->update([
                    'main_image' => $firstExistingImage->image_path,
                ]);
            }
        }

        return response()->json([
            'message' => 'Product updated successfully',
            'product' => $product->fresh()->load(
                'images',
                'sizes',
                'colors',
                'category',
                'drop',
                'sizeGuide.rows'
            )
        ]);
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        ProductImage::where('product_id', $id)->delete();
        ProductSize::where('product_id', $id)->delete();
        ProductColor::where('product_id', $id)->delete();

        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully'
        ]);
    }

    public function stockIndex()
    {
        $products = Product::with(['sizes', 'images'])->latest()->get();

        return response()->json($products);
    }

    public function updateStock(Request $request, $sizeId)
    {
        $request->validate([
            'stock' => 'required|integer|min:0',
        ]);

        $size = ProductSize::findOrFail($sizeId);
        $size->stock = $request->stock;
        $size->save();

        return response()->json([
            'message' => 'Stock updated successfully',
            'size' => $size
        ]);
    }
}