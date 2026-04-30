<?php

namespace App\Http\Controllers\Api;

use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\ProductSize;
use App\Models\OrderItem;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!auth()->check()) {
            return response()->json([
                'message' => 'Not logged in'
            ], 401);
        }

        if (strtolower(auth()->user()->role) !== 'admin') {
            return response()->json([
                'message' => 'Unauthorized',
                'your_role' => auth()->user()->role
            ], 403);
        }

        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $processingOrders = Order::where('status', 'processing')->count();
        $shippedOrders = Order::where('status', 'shipped')->count();
        $deliveredOrders = Order::where('status', 'delivered')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();

        $totalUsers = User::count();
        $totalRevenue = Order::where('status', 'delivered')->sum('total_amount');

        $lowStockCount = ProductSize::where('stock', '<', 5)->count();

        $recentOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'customer_name' => $order->full_name ?: ($order->user->name ?? 'Unknown'),
                    'total_amount' => $order->total_amount,
                    'status' => $order->status,
                    'created_at' => $order->created_at,
                ];
            });

        $lowStockProducts = ProductSize::with('product')
            ->where('stock', '<', 5)
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get()
            ->map(function ($size) {
                return [
                    'id' => $size->id,
                    'product_name' => $size->product->name ?? 'Unknown Product',
                    'size' => $size->size,
                    'stock' => $size->stock,
                ];
            });

        $statusSummary = [
            'pending' => $pendingOrders,
            'processing' => $processingOrders,
            'shipped' => $shippedOrders,
            'delivered' => $deliveredOrders,
            'cancelled' => $cancelledOrders,
        ];

        $monthlySales = Order::select(
                DB::raw("DATE_FORMAT(created_at, '%b') as month"),
                DB::raw("SUM(total_amount) as total")
            )
            ->where('status', 'delivered')
            ->whereYear('created_at', now()->year)
            ->groupBy(DB::raw("DATE_FORMAT(created_at, '%b')"))
            ->orderByRaw("MIN(created_at)")
            ->get();

        $topSellingProducts = OrderItem::select(
                'product_id',
                DB::raw('SUM(quantity) as total_qty')
            )
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name ?? 'Unknown Product',
                    'total_qty' => $item->total_qty,
                ];
            });

        return response()->json([
            'total_products' => $totalProducts,
            'total_orders' => $totalOrders,
            'pending_orders' => $pendingOrders,
            'processing_orders' => $processingOrders,
            'shipped_orders' => $shippedOrders,
            'delivered_orders' => $deliveredOrders,
            'cancelled_orders' => $cancelledOrders,
            'total_users' => $totalUsers,
            'total_revenue' => $totalRevenue,
            'low_stock' => $lowStockCount,
            'recent_orders' => $recentOrders,
            'low_stock_products' => $lowStockProducts,
            'status_summary' => $statusSummary,
            'monthly_sales' => $monthlySales,
            'top_selling_products' => $topSellingProducts,
        ]);
    }
}