<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DropController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\WishlistController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\AdminProductController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\HomepageController;
use App\Http\Controllers\Api\BestsellerItemController;
use App\Http\Controllers\Api\GenesisController;
use App\Http\Controllers\Api\DropSubscriberController;
use App\Http\Controllers\Api\StoreSettingController;
use App\Http\Controllers\Api\ShippingZoneController;
use App\Http\Controllers\Api\SizeGuideController;
use App\Http\Controllers\Api\SizeGuideGroupController;
use App\Http\Controllers\Api\CouponController;
use App\Http\Controllers\Api\AdminCouponController;
use App\Http\Controllers\Api\PromoSettingController;
use App\Http\Controllers\Api\PageSettingController;
use App\Http\Controllers\Api\AddressController;

// ==============================
// PUBLIC ROUTES
// ==============================

Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/drops', [DropController::class, 'index']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::get('/homepage', [HomepageController::class, 'index']);

Route::get('/store-settings', [StoreSettingController::class, 'index']);
Route::get('/promo-settings', [PromoSettingController::class, 'index']);
Route::get('/shipping-zones', [ShippingZoneController::class, 'index']);
Route::get('/size-guides', [SizeGuideController::class, 'index']);

Route::get('/genesis', [GenesisController::class, 'index']);
Route::get('/bestsellers', [BestsellerItemController::class, 'index']);

Route::get('/reviews/featured/homepage', [ReviewController::class, 'featured']);
Route::get('/reviews/{productId}', [ReviewController::class, 'index']);

// CMS Pages
Route::get('/pages', [PageSettingController::class, 'index']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::post('/drop-subscribers', [DropSubscriberController::class, 'store']);

Route::get('/size-guide-groups', [SizeGuideGroupController::class, 'index']);


// ==============================
// PROTECTED ROUTES
// ==============================

Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    // ✅ NEW: CHANGE PASSWORD
    Route::post('/change-password', [AuthController::class, 'changePassword']);

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index']);
    Route::post('/wishlist', [WishlistController::class, 'store']);
    Route::delete('/wishlist/{productId}', [WishlistController::class, 'destroy']);

    // Cart
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart', [CartController::class, 'store']);
    Route::put('/cart/{id}', [CartController::class, 'update']);
    Route::delete('/cart/{id}', [CartController::class, 'destroy']);

    // Orders
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders', [OrderController::class, 'index']);

    // Coupon apply
    Route::post('/apply-coupon', [CouponController::class, 'apply']);

    // Reviews
    Route::post('/reviews', [ReviewController::class, 'store']);

    // Admin Reviews
    Route::get('/admin/reviews', [ReviewController::class, 'adminIndex']);
    Route::put('/admin/reviews/{id}/approve', [ReviewController::class, 'toggleApprove']);
    Route::put('/admin/reviews/{id}/homepage', [ReviewController::class, 'toggleHomepage']);
    Route::delete('/admin/reviews/{id}', [ReviewController::class, 'destroy']);

    // ==============================
    // ADMIN ROUTES
    // ==============================

    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);

    Route::put('/admin/homepage', [HomepageController::class, 'update']);
    Route::put('/admin/store-settings', [StoreSettingController::class, 'update']);
    Route::put('/admin/promo-settings', [PromoSettingController::class, 'update']);

    // CMS Pages
    Route::put('/admin/pages', [PageSettingController::class, 'update']);

    // Coupons
    Route::get('/admin/coupons', [AdminCouponController::class, 'index']);
    Route::post('/admin/coupons', [AdminCouponController::class, 'store']);
    Route::put('/admin/coupons/{id}', [AdminCouponController::class, 'update']);
    Route::delete('/admin/coupons/{id}', [AdminCouponController::class, 'destroy']);

    // Genesis
    Route::get('/admin/genesis', [GenesisController::class, 'adminIndex']);
    Route::post('/admin/genesis', [GenesisController::class, 'store']);
    Route::get('/admin/genesis/{id}', [GenesisController::class, 'show']);
    Route::post('/admin/genesis/{id}', [GenesisController::class, 'update']);
    Route::delete('/admin/genesis/{id}', [GenesisController::class, 'destroy']);

    // Products
    Route::get('/admin/products', [ProductController::class, 'adminIndex']);
    Route::post('/admin/products', [AdminProductController::class, 'store']);
    Route::get('/admin/products/{id}', [AdminProductController::class, 'show']);
    Route::post('/admin/products/{id}', [AdminProductController::class, 'update']);
    Route::delete('/admin/products/{id}', [AdminProductController::class, 'destroy']);
    Route::delete('/admin/product-image/{id}', [AdminProductController::class, 'deleteImage']);

    // Orders
    Route::get('/admin/orders', [OrderController::class, 'adminIndex']);
    Route::get('/admin/orders/{id}', [OrderController::class, 'adminShow']);
    Route::put('/admin/orders/{id}/status', [OrderController::class, 'updateStatus']);
    Route::put('/admin/orders/{id}/note', [OrderController::class, 'updateAdminNote']);
    Route::get('/admin/orders/{id}/invoice', [OrderController::class, 'downloadInvoice']);

    // Stock
    Route::get('/admin/stock', [AdminProductController::class, 'stockIndex']);
    Route::put('/admin/stock/{sizeId}', [AdminProductController::class, 'updateStock']);

    // Categories
    Route::get('/admin/categories', [CategoryController::class, 'adminIndex']);
    Route::post('/admin/categories', [CategoryController::class, 'store']);
    Route::put('/admin/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/admin/categories/{id}', [CategoryController::class, 'destroy']);

    // Drops
    Route::get('/admin/drops', [DropController::class, 'adminIndex']);
    Route::post('/admin/drops', [DropController::class, 'store']);
    Route::get('/admin/drops/{id}', [DropController::class, 'show']);
    Route::put('/admin/drops/{id}', [DropController::class, 'update']);
    Route::delete('/admin/drops/{id}', [DropController::class, 'destroy']);

    // Best Sellers
    Route::get('/admin/bestsellers', [BestsellerItemController::class, 'adminIndex']);
    Route::post('/admin/bestsellers', [BestsellerItemController::class, 'store']);
    Route::get('/admin/bestsellers/{id}', [BestsellerItemController::class, 'show']);
    Route::post('/admin/bestsellers/{id}', [BestsellerItemController::class, 'update']);
    Route::delete('/admin/bestsellers/{id}', [BestsellerItemController::class, 'destroy']);

    // Drop Subscribers
    Route::get('/admin/drop-subscribers', [DropSubscriberController::class, 'adminIndex']);
    Route::delete('/admin/drop-subscribers/{id}', [DropSubscriberController::class, 'destroy']);

    // Shipping Zones
    Route::get('/admin/shipping-zones', [ShippingZoneController::class, 'index']);
    Route::post('/admin/shipping-zones', [ShippingZoneController::class, 'store']);
    Route::put('/admin/shipping-zones/{id}', [ShippingZoneController::class, 'update']);
    Route::delete('/admin/shipping-zones/{id}', [ShippingZoneController::class, 'destroy']);

    // Size Guides
    Route::get('/admin/size-guides', [SizeGuideController::class, 'index']);
    Route::post('/admin/size-guides', [SizeGuideController::class, 'store']);
    Route::put('/admin/size-guides/{id}', [SizeGuideController::class, 'update']);
    Route::delete('/admin/size-guides/{id}', [SizeGuideController::class, 'destroy']);

    Route::get('/admin/size-guide-groups', [SizeGuideGroupController::class, 'index']);
    Route::post('/admin/size-guide-groups', [SizeGuideGroupController::class, 'store']);
    Route::put('/admin/size-guide-groups/{id}', [SizeGuideGroupController::class, 'update']);
    Route::delete('/admin/size-guide-groups/{id}', [SizeGuideGroupController::class, 'destroy']);

    Route::post('/admin/size-guide-groups/{groupId}/rows', [SizeGuideGroupController::class, 'storeRow']);
    Route::put('/admin/size-guide-rows/{rowId}', [SizeGuideGroupController::class, 'updateRow']);
    Route::delete('/admin/size-guide-rows/{rowId}', [SizeGuideGroupController::class, 'destroyRow']);
     

    // Addresses
    Route::get('/addresses', [AddressController::class, 'index']);
    Route::post('/addresses', [AddressController::class, 'store']);
    Route::put('/addresses/{id}', [AddressController::class, 'update']);
    Route::delete('/addresses/{id}', [AddressController::class, 'destroy']);
    Route::put('/addresses/{id}/default', [AddressController::class, 'setDefault']);
    });
