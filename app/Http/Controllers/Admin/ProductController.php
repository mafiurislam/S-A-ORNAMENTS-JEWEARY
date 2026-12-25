<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Support\MediaHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        return $this->renderProductList($request, false);
    }

    public function newArrivals(Request $request): View
    {
        return $this->renderProductList($request, true);
    }

    private function renderProductList(Request $request, bool $onlyNewArrivals): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category_id');
        $categorySlug = trim((string) $request->query('category_slug', ''));
        $status = $request->query('status');
        $section = trim((string) $request->query('section', ''));

        $activeCategory = null;
        if ($categorySlug !== '') {
            $activeCategory = Category::where('slug', $categorySlug)->first();
            if ($activeCategory) {
                $categoryId = $activeCategory->id;
            }
        }

        $query = Product::with('category');

        if ($onlyNewArrivals) {
            $query->where('is_new_arrival', true);
        }

        if ($section === 'video') {
            $query->whereNotNull('video_path')->where('video_path', '!=', '');
        } elseif ($section === 'bestsellers') {
            $query->where('is_bestseller', true);
        } elseif ($section === 'our_products') {
            $query->where('is_our_product', true);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('product_code', 'like', '%' . $search . '%')
                    ->orWhere('design_number', 'like', '%' . $search . '%')
                    ->orWhere('collection_name', 'like', '%' . $search . '%');
            });
        }

        if (!empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        $products = $query->orderBy('sort_order')->latest('id')->paginate(15)->withQueryString();
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();

        $sectionContext = match (true) {
            $onlyNewArrivals => [
                'title' => 'New Arrivals Showcase',
                'subtitle' => 'Manage all jewellery designs highlighted as New Arrivals',
                'create_params' => ['new_arrival' => 1],
                'create_label' => 'Add New Arrival Design',
            ],
            $activeCategory !== null => [
                'title' => $activeCategory->name . ' — Photos & Videos',
                'subtitle' => 'View, upload MP4 videos, edit, or delete ' . $activeCategory->name . ' designs',
                'create_params' => ['category_id' => $activeCategory->id, 'bestseller' => 1],
                'create_label' => 'Add ' . $activeCategory->name . ' (Photo / Video)',
            ],
            $section === 'bestsellers' => [
                'title' => 'BESTSELLERS Section',
                'subtitle' => 'Manage jewellery photos & autoplay MP4 videos in the Bestsellers carousel',
                'create_params' => ['bestseller' => 1],
                'create_label' => 'Add Bestseller (Photo / Video)',
            ],
            $section === 'our_products' => [
                'title' => 'OUR PRODUCTS Section',
                'subtitle' => 'Manage jewellery cards displayed in the 4-column Our Products grid',
                'create_params' => ['our_product' => 1],
                'create_label' => 'Add to Our Products',
            ],
            $section === 'video' => [
                'title' => 'Video Products (.MP4 Showcase)',
                'subtitle' => 'All jewellery designs with autoplay showcase videos',
                'create_params' => ['bestseller' => 1],
                'create_label' => 'Upload New Video Product',
            ],
            default => [
                'title' => 'All Jewellery Products',
                'subtitle' => 'Full CRUD management for all photos, MP4 videos, and specifications',
                'create_params' => [],
                'create_label' => 'Add Photo / Video Product',
            ],
        };

        return view('admin.products.index', compact(
            'products',
            'categories',
            'search',
            'categoryId',
            'status',
            'section',
            'onlyNewArrivals',
            'sectionContext'
        ));
    }

    public function create(Request $request): View
    {
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();
        $product = new Product([
            'category_id' => $request->query('category_id'),
            'is_active' => true,
            'is_our_product' => $request->boolean('our_product', true),
            'is_new_arrival' => $request->boolean('new_arrival', false),
            'is_bestseller' => $request->boolean('bestseller', false),
            'sort_order' => 0,
        ]);

        return view('admin.products.form', compact('categories', 'product'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        $hasPhoto = $request->hasFile('main_image_file') || !empty($validated['main_image_url']);
        $hasVideo = $request->hasFile('video_file') || !empty($validated['video_url']);
        if (!$hasPhoto && !$hasVideo) {
            return back()
                ->withInput()
                ->withErrors(['media_required' => 'Please upload at least one: either a Product Photo or a Product Video (MP4). Additional photos are optional.']);
        }

        $data = $this->extractProductAttributes($request, $validated);
        $data['slug'] = Product::uniqueSlug($data['name']);
        if (empty($data['product_code'])) {
            $data['product_code'] = $this->generateUniqueProductCode();
        }

        if ($request->hasFile('main_image_file')) {
            $data['main_image'] = MediaHelper::storeImage($request->file('main_image_file'), 'products');
        } elseif (!empty($validated['main_image_url'])) {
            $data['main_image'] = $validated['main_image_url'];
        }

        if ($request->hasFile('video_file')) {
            $data['video_path'] = MediaHelper::storeVideo($request->file('video_file'), 'products');
        } elseif (!empty($validated['video_url'])) {
            $data['video_path'] = $validated['video_url'];
        }

        $product = Product::create($data);
        $this->saveAdditionalImages($request, $product);

        return redirect()->route('admin.products.index')
            ->with('success', 'Jewellery product "' . $product->name . '" added successfully.');
    }

    public function edit(Product $product): View
    {
        $product->load('images');
        $categories = Category::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.products.form', compact('categories', 'product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product->id);

        $willHavePhoto = $request->hasFile('main_image_file')
            || !empty($validated['main_image_url'])
            || !empty($product->main_image);
        $willHaveVideo = !$request->boolean('remove_video')
            && ($request->hasFile('video_file') || !empty($validated['video_url']) || !empty($product->video_path));

        if (!$willHavePhoto && !$willHaveVideo) {
            return back()
                ->withInput()
                ->withErrors(['media_required' => 'Please upload or keep at least one: either a Product Photo or a Product Video (MP4). Additional photos are optional.']);
        }

        $data = $this->extractProductAttributes($request, $validated);
        $data['slug'] = Product::uniqueSlug($data['name'], $product->id);
        if (empty($data['product_code'])) {
            $data['product_code'] = $product->product_code ?: $this->generateUniqueProductCode();
        }

        if ($request->hasFile('main_image_file')) {
            MediaHelper::deleteIfLocal($product->main_image);
            $data['main_image'] = MediaHelper::storeImage($request->file('main_image_file'), 'products');
        } elseif (!empty($validated['main_image_url'])) {
            if ($product->main_image !== $validated['main_image_url']) {
                MediaHelper::deleteIfLocal($product->main_image);
            }
            $data['main_image'] = $validated['main_image_url'];
        }

        if ($request->boolean('remove_video')) {
            MediaHelper::deleteIfLocal($product->video_path);
            $data['video_path'] = null;
        } elseif ($request->hasFile('video_file')) {
            MediaHelper::deleteIfLocal($product->video_path);
            $data['video_path'] = MediaHelper::storeVideo($request->file('video_file'), 'products');
        } elseif (!empty($validated['video_url'])) {
            if ($product->video_path !== $validated['video_url']) {
                MediaHelper::deleteIfLocal($product->video_path);
            }
            $data['video_path'] = $validated['video_url'];
        }

        $product->update($data);
        $this->saveAdditionalImages($request, $product);

        return redirect()->route('admin.products.index')
            ->with('success', 'Jewellery product "' . $product->name . '" updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->load('images');
        MediaHelper::deleteIfLocal($product->main_image);
        MediaHelper::deleteIfLocal($product->video_path);
        foreach ($product->images as $img) {
            MediaHelper::deleteIfLocal($img->image_path);
        }
        $name = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Jewellery product "' . $name . '" deleted.');
    }

    public function toggleActive(Product $product): RedirectResponse
    {
        $product->update(['is_active' => !$product->is_active]);

        return back()->with('success', '"' . $product->name . '" is now ' . ($product->is_active ? 'Active' : 'Inactive') . '.');
    }

    public function toggleNewArrival(Product $product): RedirectResponse
    {
        $product->update(['is_new_arrival' => !$product->is_new_arrival]);

        return back()->with('success', '"' . $product->name . '" ' . ($product->is_new_arrival ? 'marked as New Arrival' : 'removed from New Arrivals') . '.');
    }

    public function destroyImage(ProductImage $productImage): RedirectResponse
    {
        MediaHelper::deleteIfLocal($productImage->image_path);
        $productImage->delete();

        return back()->with('success', 'Additional product image removed.');
    }

    private function validateProduct(Request $request, ?int $productId = null): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:180'],
            'product_code' => [
                'nullable',
                'string',
                'max:80',
                Rule::unique('products', 'product_code')->ignore($productId),
            ],
            'collection_name' => ['nullable', 'string', 'max:140'],
            'design_type' => ['nullable', 'string', 'max:140'],
            'badge_text' => ['nullable', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:5000'],
            'main_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'main_image_url' => ['nullable', 'url', 'max:500'],
            'video_file' => ['nullable', 'file', 'mimes:mp4,webm,mov', 'max:15360'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'additional_images' => ['nullable', 'array'],
            'additional_images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'additional_image_urls' => ['nullable', 'string', 'max:2500'],
            'metal_type' => ['nullable', 'string', 'max:100'],
            'gold_purity' => ['nullable', 'string', 'max:60'],
            'gross_weight' => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'net_gold_weight' => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'stone_weight' => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'diamond_weight' => ['nullable', 'numeric', 'min:0', 'max:99999'],
            'stone_type' => ['nullable', 'string', 'max:120'],
            'stone_colour' => ['nullable', 'string', 'max:100'],
            'diamond_quality' => ['nullable', 'string', 'max:120'],
            'making_type' => ['nullable', 'string', 'max:120'],
            'jewellery_finish' => ['nullable', 'string', 'max:120'],
            'hallmark_info' => ['nullable', 'string', 'max:120'],
            'huid' => ['nullable', 'string', 'max:80'],
            'design_number' => ['nullable', 'string', 'max:80'],
            'occasion' => ['nullable', 'string', 'max:120'],
            'gender' => ['nullable', 'string', 'max:60'],
            'custom_spec_labels' => ['nullable', 'array'],
            'custom_spec_labels.*' => ['nullable', 'string', 'max:120'],
            'custom_spec_values' => ['nullable', 'array'],
            'custom_spec_values.*' => ['nullable', 'string', 'max:250'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:99999'],
        ]);
    }

    private function extractProductAttributes(Request $request, array $validated): array
    {
        $labels = $request->input('custom_spec_labels', []);
        $values = $request->input('custom_spec_values', []);
        $customSpecs = [];

        if (is_array($labels) && is_array($values)) {
            foreach ($labels as $idx => $rawLabel) {
                $label = trim((string) $rawLabel);
                $value = trim((string) ($values[$idx] ?? ''));
                if ($label !== '' && $value !== '') {
                    $customSpecs[] = ['label' => $label, 'value' => $value];
                }
            }
        }

        return [
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'product_code' => !empty($validated['product_code']) ? strtoupper(trim($validated['product_code'])) : null,
            'collection_name' => $validated['collection_name'] ?? null,
            'design_type' => $validated['design_type'] ?? null,
            'badge_text' => $validated['badge_text'] ?? null,
            'description' => $validated['description'] ?? null,
            'metal_type' => $validated['metal_type'] ?? null,
            'gold_purity' => $validated['gold_purity'] ?? null,
            'gross_weight' => $validated['gross_weight'] ?? null,
            'net_gold_weight' => $validated['net_gold_weight'] ?? null,
            'stone_weight' => $validated['stone_weight'] ?? null,
            'diamond_weight' => $validated['diamond_weight'] ?? null,
            'stone_type' => $validated['stone_type'] ?? null,
            'stone_colour' => $validated['stone_colour'] ?? null,
            'diamond_quality' => $validated['diamond_quality'] ?? null,
            'making_type' => $validated['making_type'] ?? null,
            'jewellery_finish' => $validated['jewellery_finish'] ?? null,
            'hallmark_info' => $validated['hallmark_info'] ?? null,
            'huid' => $validated['huid'] ?? null,
            'design_number' => $validated['design_number'] ?? null,
            'occasion' => $validated['occasion'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'custom_specifications' => $customSpecs,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_new_arrival' => $request->boolean('is_new_arrival'),
            'is_bestseller' => $request->boolean('is_bestseller'),
            'is_our_product' => $request->boolean('is_our_product'),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    private function saveAdditionalImages(Request $request, Product $product): void
    {
        $nextOrder = ((int) $product->images()->max('sort_order')) + 1;

        if ($request->hasFile('additional_images')) {
            foreach ($request->file('additional_images') as $file) {
                if ($file) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => MediaHelper::storeImage($file, 'products'),
                        'sort_order' => $nextOrder++,
                    ]);
                }
            }
        }

        $rawUrls = trim((string) $request->input('additional_image_urls', ''));
        if ($rawUrls !== '') {
            $lines = preg_split('/[\r\n,]+/', $rawUrls);
            foreach ($lines as $line) {
                $url = trim($line);
                if (filter_var($url, FILTER_VALIDATE_URL)) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_path' => $url,
                        'sort_order' => $nextOrder++,
                    ]);
                }
            }
        }
    }

    private function generateUniqueProductCode(): string
    {
        do {
            $code = 'SAO-' . strtoupper(Str::random(6));
        } while (Product::where('product_code', $code)->exists());

        return $code;
    }
}
