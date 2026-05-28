<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('products')
            ->latest()
            ->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $validated = $request->validated();
            $validated['slug'] = Category::makeSlug($validated['name']);
            $validated['status'] = $request->boolean('status');

            Category::create($validated);

            DB::commit();

            return redirect(route('admin.categories.index'))
                ->with('successMessage', 'Category Added Successfully')
                ->with('success', 'Category created successfully.');
        } catch (QueryException $e) {
            DB::rollBack();

            if ((string) $e->getCode() === '23000') {
                return redirect(route('admin.categories.index'))
                    ->with('alertMessage', 'Duplicate entry detected! Please reload and try again.')
                    ->with('error', 'Duplicate entry detected! Please reload and try again.');
            }

            return redirect(route('admin.categories.index'))
                ->with('alertMessage', 'Database Error: ' . $e->getMessage())
                ->with('error', 'Database Error: ' . $e->getMessage());
        } catch (Throwable $e) {
            DB::rollBack();

            return redirect(route('admin.categories.index'))
                ->with('alertMessage', 'Oops! Something went wrong: ' . $e->getMessage())
                ->with('error', 'Oops! Something went wrong: ' . $e->getMessage());
        }
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $validated = $request->validated();
            $validated['slug'] = Category::makeSlug($validated['name'], $category->id);
            $validated['status'] = $request->boolean('status');

            $category->fill($validated);
            $category->save();

            DB::commit();

            return redirect(route('admin.categories.index'))
                ->with('successMessage', 'Category Updated Successfully')
                ->with('success', 'Category updated successfully.');
        } catch (QueryException $e) {
            DB::rollBack();

            if ((string) $e->getCode() === '23000') {
                return redirect(route('admin.categories.index'))
                    ->with('alertMessage', 'Duplicate entry detected! Please reload and try again.')
                    ->with('error', 'Duplicate entry detected! Please reload and try again.');
            }

            return redirect(route('admin.categories.index'))
                ->with('alertMessage', 'Database Error: ' . $e->getMessage())
                ->with('error', 'Database Error: ' . $e->getMessage());
        } catch (Throwable $e) {
            DB::rollBack();

            return redirect(route('admin.categories.index'))
                ->with('alertMessage', 'Oops! Something went wrong: ' . $e->getMessage())
                ->with('error', 'Oops! Something went wrong: ' . $e->getMessage());
        }
    }

    public function category_list_ajax(): JsonResponse
    {
        try {
            $categories = Category::withCount('products')
                ->latest()
                ->get()
                ->map(function (Category $category): array {
                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'slug' => $category->slug,
                        'products_count' => $category->products_count,
                        'status' => $category->status ? 'Active' : 'Inactive',
                        'edit_url' => route('admin.categories.edit', $category->id),
                    ];
                });

            return response()->json([
                'status' => true,
                'data' => $categories,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Oops! Something went wrong: ' . $e->getMessage(),
                'data' => [],
            ], 500);
        }
    }

    public function destroy(Category $category): RedirectResponse
    {
        DB::beginTransaction();

        try {
            if ($category->products()->exists()) {
                DB::rollBack();

                return back()
                    ->with('alertMessage', 'This category is assigned to products and cannot be deleted.')
                    ->with('error', 'This category is assigned to products and cannot be deleted.');
            }

            $category->delete();

            DB::commit();

            return redirect(route('admin.categories.index'))
                ->with('successMessage', 'Category Deleted Successfully')
                ->with('success', 'Category deleted successfully.');
        } catch (QueryException $e) {
            DB::rollBack();

            return redirect(route('admin.categories.index'))
                ->with('alertMessage', 'Database Error: ' . $e->getMessage())
                ->with('error', 'Database Error: ' . $e->getMessage());
        } catch (Throwable $e) {
            DB::rollBack();

            return redirect(route('admin.categories.index'))
                ->with('alertMessage', 'Oops! Something went wrong: ' . $e->getMessage())
                ->with('error', 'Oops! Something went wrong: ' . $e->getMessage());
        }
    }
}