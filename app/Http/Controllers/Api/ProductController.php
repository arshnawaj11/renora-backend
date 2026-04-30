<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\ProductImage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with([
                'category',
                'drop',
                'images',
                'sizes',
                'colors',
                'sizeGuide.rows',
            ])
            ->where('status', true)
            ->get();

        return response()->json($products);
    }

    public function show($id)
    {
        $product = Product::with([
                'category',
                'drop',
                'images',
                'sizes',
                'colors',
                'sizeGuide.rows',
            ])
            ->where('status', true)
            ->findOrFail($id);

        return response()->json($product);
    }

    public function adminIndex(Request $request)
    {
        if (!auth()->check()) {
            return response()->json([
                'message' => 'Not logged in'
            ], 401);
        }

        if (strtolower(auth()->user()->role) !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $query = Product::with([
            'images',
            'sizes',
            'colors',
            'category',
            'drop',
            'sizeGuide.rows',
        ]);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('drop_id')) {
            $query->where('drop_id', $request->drop_id);
        }

        if ($request->filled('sort')) {
            if ($request->sort === 'price_low') {
                $query->orderBy('price', 'asc');
            } elseif ($request->sort === 'price_high') {
                $query->orderBy('price', 'desc');
            } else {
                $query->latest();
            }
        } else {
            $query->latest();
        }

        return response()->json($query->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'sale_price' => 'nullable|numeric',
            'category_id' => 'nullable|exists:categories,id',
            'drop_id' => 'nullable|exists:drops,id',
            'size_guide_group_id' => 'nullable|exists:size_guide_groups,id',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $product = Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . time(),
            'description' => $request->description,
            'price' => $request->price,
            'sale_price' => $request->sale_price,
            'category_id' => $request->category_id,
            'drop_id' => $request->drop_id,
            'size_guide_group_id' => $request->size_guide_group_id,
            'status' => true,
        ]);

        $firstImagePath = null;

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                ]);

                if (!$firstImagePath) {
                    $firstImagePath = $path;
                }
            }
        }

        if ($firstImagePath) {
            $product->update([
                'main_image' => $firstImagePath,
            ]);
        }

        return response()->json([
            'message' => 'Product created successfully',
            'product' => $product->load([
                'images',
                'sizes',
                'colors',
                'category',
                'drop',
                'sizeGuide.rows',
            ]),
        ], 201);
    }
}