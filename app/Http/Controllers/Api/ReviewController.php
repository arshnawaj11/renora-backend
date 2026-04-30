<?php

namespace App\Http\Controllers\Api;

use App\Models\Review;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ReviewController extends Controller
{
    // GET REVIEWS BY PRODUCT
    public function index($productId)
    {
        $reviews = Review::with('user')
            ->where('product_id', $productId)
            ->where('is_approved', 1)
            ->latest()
            ->get();

        return response()->json($reviews);
    }

    // STORE REVIEW
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string'
        ]);

        $review = Review::create([
            'user_id' => $request->user()->id,
            'product_id' => $request->product_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_approved' => 0,
            'show_on_homepage' => 0,
        ]);

        $review->load('user');

        return response()->json($review);
    }

    // GET FEATURED REVIEWS FOR HOMEPAGE
    public function featured()
    {
        $reviews = Review::with(['user', 'product'])
            ->where('is_approved', 1)
            ->where('show_on_homepage', 1)
            ->latest()
            ->take(6)
            ->get();

        return response()->json($reviews);
    }

    // ADMIN: GET ALL REVIEWS
    public function adminIndex()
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

        $reviews = Review::with(['user', 'product'])
            ->latest()
            ->get();

        return response()->json($reviews);
    }

    // ADMIN: TOGGLE APPROVAL
    public function toggleApprove($id)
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

        $review = Review::findOrFail($id);
        $review->is_approved = !$review->is_approved;

        // if unapproved, also remove from homepage
        if (!$review->is_approved) {
            $review->show_on_homepage = 0;
        }

        $review->save();

        return response()->json([
            'message' => 'Review approval updated',
            'review' => $review
        ]);
    }

    // ADMIN: TOGGLE HOMEPAGE
    public function toggleHomepage($id)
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

        $review = Review::findOrFail($id);

        // only approved reviews can show on homepage
        if (!$review->is_approved) {
            return response()->json([
                'message' => 'Approve the review first before showing on homepage'
            ], 422);
        }

        $review->show_on_homepage = !$review->show_on_homepage;
        $review->save();

        return response()->json([
            'message' => 'Homepage review status updated',
            'review' => $review
        ]);
    }

    // ADMIN: DELETE REVIEW
    public function destroy($id)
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

        $review = Review::findOrFail($id);
        $review->delete();

        return response()->json([
            'message' => 'Review deleted successfully'
        ]);
    }
}