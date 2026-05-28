<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Throwable;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return $this->index();
    }

    public function index(): View
    {
        try {
            return view('admin.dashboard', [
                'productsCount' => Product::count(),
                'categoriesCount' => Category::count(),
                'usersCount' => User::count(),
                'latestProducts' => Product::with('category')->latest()->take(5)->get(),
            ]);
        } catch (Throwable $e) {
            return view('admin.dashboard', [
                'productsCount' => 0,
                'categoriesCount' => 0,
                'usersCount' => 0,
                'latestProducts' => collect(),
            ])->with('alertMessage', 'Oops! Something went wrong: '.$e->getMessage());
        }
    }

    public function dashboard_summary_ajax(): JsonResponse
    {
        try {
            return response()->json([
                'status' => true,
                'products_count' => DB::table('products')->count(),
                'categories_count' => DB::table('categories')->count(),
                'users_count' => DB::table('users')->count(),
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Oops! Something went wrong: '.$e->getMessage(),
            ], 500);
        }
    }
}