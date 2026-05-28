<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Intervention\Image\Laravel\Facades\Image;
use Throwable;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with('category')
            ->latest()
            ->paginate(10);

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        $categories = Category::where('status', true)
            ->orderBy('name')
            ->get();

        return view('admin.products.create', compact('categories'));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $validated = $request->validated();

            $validated['slug'] = Product::makeSlug($validated['name']);
            $validated['status'] = $request->boolean('status');
            $validated['image'] = $this->storeImage($request->input('cropped_image'));

            unset($validated['cropped_image']);

            Product::create($validated);

            DB::commit();

            return redirect(route('admin.products.index'))
                ->with('successMessage', 'Product Added Successfully')
                ->with('success', 'Product created successfully.');
        } catch (QueryException $e) {
            DB::rollBack();

            if ((string) $e->getCode() === '23000') {
                return redirect(route('admin.products.index'))
                    ->with('alertMessage', 'Duplicate entry detected! Please reload and try again.')
                    ->with('error', 'Duplicate entry detected! Please reload and try again.');
            }

            return redirect(route('admin.products.index'))
                ->with('alertMessage', 'Database Error: '.$e->getMessage())
                ->with('error', 'Database Error: '.$e->getMessage());
        } catch (Throwable $e) {
            DB::rollBack();

            return redirect(route('admin.products.index'))
                ->with('alertMessage', 'Oops! Something went wrong: '.$e->getMessage())
                ->with('error', 'Oops! Something went wrong: '.$e->getMessage());
        }
    }

    public function edit(Product $product): View
    {
        $categories = Category::where('status', true)
            ->orderBy('name')
            ->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        DB::beginTransaction();

        try {
            $validated = $request->validated();

            $validated['slug'] = Product::makeSlug($validated['name'], $product->id);
            $validated['status'] = $request->boolean('status');

            if ($request->filled('cropped_image')) {
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }

                $validated['image'] = $this->storeImage($request->input('cropped_image'));
            }

            unset($validated['cropped_image']);

            $product->fill($validated);
            $product->save();

            DB::commit();

            return redirect(route('admin.products.index'))
                ->with('successMessage', 'Product Updated Successfully')
                ->with('success', 'Product updated successfully.');
        } catch (QueryException $e) {
            DB::rollBack();

            if ((string) $e->getCode() === '23000') {
                return redirect(route('admin.products.index'))
                    ->with('alertMessage', 'Duplicate entry detected! Please reload and try again.')
                    ->with('error', 'Duplicate entry detected! Please reload and try again.');
            }

            return redirect(route('admin.products.index'))
                ->with('alertMessage', 'Database Error: '.$e->getMessage())
                ->with('error', 'Database Error: '.$e->getMessage());
        } catch (Throwable $e) {
            DB::rollBack();

            return redirect(route('admin.products.index'))
                ->with('alertMessage', 'Oops! Something went wrong: '.$e->getMessage())
                ->with('error', 'Oops! Something went wrong: '.$e->getMessage());
        }
    }

    public function product_list_ajax(): JsonResponse
    {
        try {
            $products = Product::query()
                ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
                ->select('products.*', 'categories.name as category_name')
                ->orderByDesc('products.id')
                ->get()
                ->map(function ($product): array {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'slug' => $product->slug,
                        'category_name' => $product->category_name,
                        'price' => number_format((float) $product->price, 2),
                        'status' => $product->status ? 'Active' : 'Inactive',
                        'edit_url' => route('admin.products.edit', $product->id),
                    ];
                });

            return response()->json([
                'status' => true,
                'data' => $products,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status' => false,
                'message' => 'Oops! Something went wrong: '.$e->getMessage(),
                'data' => [],
            ], 500);
        }
    }

    public function destroy(Product $product): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole('Admin'), 403);

        DB::beginTransaction();

        try {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $product->delete();

            DB::commit();

            return redirect(route('admin.products.index'))
                ->with('successMessage', 'Product Deleted Successfully')
                ->with('success', 'Product deleted successfully.');
        } catch (QueryException $e) {
            DB::rollBack();

            return redirect(route('admin.products.index'))
                ->with('alertMessage', 'Database Error: '.$e->getMessage())
                ->with('error', 'Database Error: '.$e->getMessage());
        } catch (Throwable $e) {
            DB::rollBack();

            return redirect(route('admin.products.index'))
                ->with('alertMessage', 'Oops! Something went wrong: '.$e->getMessage())
                ->with('error', 'Oops! Something went wrong: '.$e->getMessage());
        }
    }

    private function storeImage(?string $image): ?string
    {
        if (! $image) {
            return null;
        }

        $content = preg_replace('/^data:image\/\w+;base64,/', '', $image);
        $decodedContent = base64_decode($content);

        $fileName = 'products/'.uniqid('product_', true).'.jpg';

        $processed = Image::read($decodedContent)
            ->cover(800, 800)
            ->toJpeg(85);

        Storage::disk('public')->put($fileName, $processed);

        return $fileName;
    }
}