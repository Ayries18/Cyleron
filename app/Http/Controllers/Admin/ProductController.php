<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('cari')->toString();

        $products = Product::query()
            ->with(['category', 'images', 'variants'])
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->latest()
            ->paginate(12);

        return view('admin.products.index', compact('products', 'search'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.products.form', [
            'product' => new Product(['weight_grams' => 300, 'is_active' => true]),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        DB::transaction(function () use ($request, $validated): void {
            $slug = Str::slug($validated['name']);
            if (Product::withTrashed()->where('slug', $slug)->exists()) {
                $slug .= '-'.Str::lower(Str::random(4));
            }

            $product = Product::create([
                'category_id' => (int) $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $slug,
                'description' => $validated['description'],
                'material' => $validated['material'],
                'care_instructions' => $validated['care_instructions'] ?? null,
                'price' => (int) $validated['price'],
                'discount_price' => ! empty($validated['discount_price']) ? (int) $validated['discount_price'] : null,
                'weight_grams' => (int) $validated['weight_grams'],
                'is_active' => $request->boolean('is_active'),
                'is_featured' => $request->boolean('is_featured'),
                'size_chart' => [
                    ['size' => 'S', 'chest' => '52 cm', 'length' => '68 cm'],
                    ['size' => 'M', 'chest' => '55 cm', 'length' => '70 cm'],
                    ['size' => 'L', 'chest' => '58 cm', 'length' => '72 cm'],
                    ['size' => 'XL', 'chest' => '61 cm', 'length' => '74 cm'],
                    ['size' => 'XXL', 'chest' => '64 cm', 'length' => '76 cm'],
                ],
            ]);

            $this->syncImages($request, $product);
            $this->syncVariants($request, $product);
        });

        return redirect()->route('admin.products.index')->with('success', 'Produk dan varian baru berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $product->load(['images', 'variants']);
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        DB::transaction(function () use ($request, $product, $validated): void {
            $product->update([
                'category_id' => (int) $validated['category_id'],
                'name' => $validated['name'],
                'description' => $validated['description'],
                'material' => $validated['material'],
                'care_instructions' => $validated['care_instructions'] ?? null,
                'price' => (int) $validated['price'],
                'discount_price' => ! empty($validated['discount_price']) ? (int) $validated['discount_price'] : null,
                'weight_grams' => (int) $validated['weight_grams'],
                'is_active' => $request->boolean('is_active'),
                'is_featured' => $request->boolean('is_featured'),
            ]);

            $this->syncImages($request, $product);
            $this->syncVariants($request, $product);
        });

        return redirect()->route('admin.products.index')->with('success', 'Produk & stok varian berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string'],
            'material' => ['required', 'string', 'max:180'],
            'care_instructions' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:1000'],
            'discount_price' => ['nullable', 'integer', 'min:0', 'lt:price'],
            'weight_grams' => ['required', 'integer', 'min:10'],
            'images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.size' => ['required', 'string', 'max:20'],
            'variants.*.color' => ['required', 'string', 'max:60'],
            'variants.*.color_hex' => ['nullable', 'string', 'max:20'],
            'variants.*.stock' => ['required', 'integer', 'min:0'],
            'variants.*.additional_price' => ['nullable', 'integer', 'min:0'],
        ]);
    }

    private function syncImages(Request $request, Product $product): void
    {
        if ($request->hasFile('images')) {
            $order = $product->images()->max('sort_order') ?? 0;
            foreach ($request->file('images') as $file) {
                $path = $file->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'media/'.$path,
                    'label' => 'Foto Produk',
                    'sort_order' => ++$order,
                ]);
            }
        } elseif ($product->images()->count() === 0) {
            $catSlug = $product->category?->slug ?? 'kaos';
            foreach ($this->defaultImagesForCategory($catSlug) as $idx => $img) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $img['path'],
                    'label' => $img['label'],
                    'color' => $img['color'] ?? null,
                    'sort_order' => $idx + 1,
                ]);
            }
        }
    }

    private function defaultImagesForCategory(string $categorySlug): array
    {
        return match ($categorySlug) {
            'hoodie' => [
                ['path' => 'images/products/core-hoodie-black.jpg', 'label' => 'Tampak Depan', 'color' => null],
                ['path' => 'images/products/cut-hoodie.jpg', 'label' => 'Detail Tudung & Bahu', 'color' => null],
                ['path' => 'images/products/detail-fleece.jpg', 'label' => 'Detail Kain Fleece', 'color' => null],
            ],
            'kemeja' => [
                ['path' => 'images/products/ripstop-shirt-khaki.jpg', 'label' => 'Tampak Depan', 'color' => null],
                ['path' => 'images/products/cut-shirt.jpg', 'label' => 'Detail Kerah & Saku', 'color' => null],
                ['path' => 'images/products/detail-ripstop.jpg', 'label' => 'Detail Kain Ripstop', 'color' => null],
            ],
            'celana' => [
                ['path' => 'images/products/cargo-pants-olive.jpg', 'label' => 'Tampak Depan', 'color' => null],
                ['path' => 'images/products/cut-cargo.jpg', 'label' => 'Detail Saku & Jahitan', 'color' => null],
                ['path' => 'images/products/detail-denim.jpg', 'label' => 'Detail Material', 'color' => null],
            ],
            'aksesoris' => [
                ['path' => 'images/products/ripstop-cap-charcoal.jpg', 'label' => 'Tampak Depan', 'color' => null],
                ['path' => 'images/products/detail-ripstop.jpg', 'label' => 'Detail Material', 'color' => null],
            ],
            default => [
                ['path' => 'images/products/boxy-tee-charcoal.jpg', 'label' => 'Tampak Depan', 'color' => null],
                ['path' => 'images/products/cut-tee.jpg', 'label' => 'Detail Kerah & Bahu', 'color' => null],
                ['path' => 'images/products/detail-cotton.jpg', 'label' => 'Detail Kain Cotton', 'color' => null],
            ],
        };
    }

    private function syncVariants(Request $request, Product $product): void
    {
        $keepIds = [];
        foreach ($request->input('variants', []) as $idx => $row) {
            $variantId = isset($row['id']) && is_numeric($row['id']) ? (int) $row['id'] : null;
            $size = trim((string) $row['size']);
            $color = trim((string) $row['color']);
            $sku = 'CYL-'.$product->id.'-'.strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $color) ?: 'CLR', 0, 3)).'-'.strtoupper(str_replace(' ', '', $size)).'-'.($idx + 1);

            if ($variantId) {
                $variant = ProductVariant::where('product_id', $product->id)->where('id', $variantId)->first();
                if ($variant) {
                    $variant->update([
                        'size' => $size,
                        'color' => $color,
                        'color_hex' => $row['color_hex'] ?: '#1F2937',
                        'stock' => (int) $row['stock'],
                        'additional_price' => (int) ($row['additional_price'] ?? 0),
                    ]);
                    $keepIds[] = $variant->id;
                    continue;
                }
            }

            $created = ProductVariant::query()->updateOrCreate(
                ['product_id' => $product->id, 'size' => $size, 'color' => $color],
                [
                    'sku' => $sku,
                    'color_hex' => $row['color_hex'] ?: '#1F2937',
                    'stock' => (int) $row['stock'],
                    'additional_price' => (int) ($row['additional_price'] ?? 0),
                ]
            );
            $keepIds[] = $created->id;
        }

        if ($keepIds !== []) {
            $product->variants()->whereNotIn('id', $keepIds)->delete();
        }
    }
}
