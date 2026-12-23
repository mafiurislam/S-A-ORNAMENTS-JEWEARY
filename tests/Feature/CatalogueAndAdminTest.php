<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\ShowcaseSection;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CatalogueAndAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_kisna_styled_homepage_renders_expected_sections_and_omits_removed_ones(): void
    {
        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('sa-header-logo-only', false);
        $home->assertSee('fa-whatsapp', false);
        $home->assertSee('fa-phone-volume', false);
        $home->assertSee('62943 69976');
        $home->assertSee('BESTSELLERS');
        $home->assertSee('DISCOVER SPECIAL');
        $home->assertSee('OUR PRODUCTS');
        $home->assertSee('EXPLORE COLLECTIONS');
        $home->assertDontSee('WHY KISNA');
        $home->assertDontSee('DESIGN OF THE MONTH');
        $home->assertDontSee('VISIT OUR STORE');
        $home->assertDontSee('name="search"', false);
        $home->assertDontSee('Add to Cart');
        $home->assertDontSee('₹');

        $this->get('/collections')->assertOk()->assertSee('ALL JEWELLERY COLLECTIONS');
    }

    public function test_collections_category_filter_works(): void
    {
        $this->get('/collections?category=chain')
            ->assertOk()
            ->assertSee('Imperial Solid Cuban Link Gold Chain')
            ->assertDontSee('Infinia Sculpted Gold Ring');
    }

    public function test_product_detail_renders_custom_specs_and_hides_empty_fields(): void
    {
        $ring = Product::where('product_code', 'SAO-RG-101')->firstOrFail();
        $detail = $this->get(route('product.show', $ring->slug));
        $detail->assertOk();
        $detail->assertSee($ring->name);
        $detail->assertSee('SAO-RG-101');
        $detail->assertSee('Ring Size Range');
        $detail->assertSee('Lifetime Complimentary Polish');
        $detail->assertDontSee('Diamond Weight');
        $detail->assertDontSee('Add to Cart');

        $ring->update(['is_active' => false]);
        $this->get(route('product.show', $ring->slug))->assertNotFound();
    }

    public function test_admin_requires_authentication_and_accepts_seeded_credentials(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');

        $this->post('/admin/login', [
            'login' => 'admin12345',
            'password' => 'admin123',
        ])->assertRedirect('/admin/dashboard');

        $this->get('/admin/dashboard')->assertOk()->assertSee('Total Products');
    }

    public function test_admin_can_create_product_with_custom_specifications_and_manage_showcase(): void
    {
        Storage::fake('public');
        $admin = User::where('username', 'admin12345')->firstOrFail();
        $this->actingAs($admin);

        $category = Category::firstOrFail();

        $this->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Custom Spec Royal Ring',
            'product_code' => 'SAO-CUS-501',
            'badge_text' => 'EXCLUSIVE',
            'is_bestseller' => '1',
            'is_our_product' => '1',
            'is_active' => '1',
            'custom_spec_labels' => ['Hallmark Agency', 'Warranty'],
            'custom_spec_values' => ['BIS Rajkot', '5 Years Polish'],
            'main_image_file' => UploadedFile::fake()->image('ring.jpg', 800, 800),
        ])->assertRedirect('/admin/products');

        $product = Product::where('product_code', 'SAO-CUS-501')->firstOrFail();
        $this->get(route('product.show', $product->slug))
            ->assertOk()
            ->assertSee('Hallmark Agency')
            ->assertSee('BIS Rajkot')
            ->assertSee('5 Years Polish');

        $showcase = ShowcaseSection::firstOrFail();
        $this->put('/admin/showcase/' . $showcase->id, [
            'title' => 'UPDATED SHOWCASE TILE',
            'link_url' => '/collections',
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('showcase_sections', [
            'id' => $showcase->id,
            'title' => 'UPDATED SHOWCASE TILE',
        ]);
    }

    public function test_admin_can_update_colour_theme_and_enforces_banner_limit(): void
    {
        Storage::fake('public');
        $admin = User::where('username', 'admin12345')->firstOrFail();
        $this->actingAs($admin);

        $this->put('/admin/settings/company', [
            'company_name' => 'S A ORNAMENTS',
            'phone' => '62943 69976',
            'email' => 'Bhaiazim10@gmail.com',
            'address' => 'Place Road, Mama Sahab Temple, Rajkot, Gujarat, India.',
            'theme_preset' => 'rose_gold',
            'primary_color' => '#8B2252',
            'secondary_color' => '#C9A24A',
            'surface_color' => '#FDF2F6',
            'background_color' => '#FFFDF9',
            'dark_text_color' => '#2A1520',
        ])->assertSessionHas('success');

        $this->get('/')->assertOk()->assertSee('--sa-primary: #8B2252;', false);

        while (Banner::count() < Banner::MAX_BANNERS) {
            Banner::create([
                'banner_name' => 'Banner ' . (Banner::count() + 1),
                'image_url' => 'https://example.com/b.jpg',
                'display_order' => Banner::count() + 1,
                'is_active' => true,
            ]);
        }

        $this->post('/admin/banners', [
            'banner_name' => 'Overflow Banner',
            'image_url' => 'https://example.com/b19.jpg',
        ])->assertRedirect('/admin/banners')->assertSessionHas('error');
    }
}
