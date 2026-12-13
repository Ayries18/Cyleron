<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Livewire\CatalogPage;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_homepage_renders_brand_categories_and_products(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('CYLERON')
            ->assertSee('BEYOND THE ORDINARY')
            ->assertSee('images/brand/cyleron-logo.png')
            ->assertSee('favicon.ico')
            ->assertSee('Kaos')
            ->assertSee('Hoodie')
            ->assertSee('Cyleron Heavyweight Boxy Tee 240GSM');
    }

    public function test_catalog_filters_by_search_category_and_shows_sold_out_badge(): void
    {
        $response = $this->get(route('catalog.index'));
        $response->assertOk()->assertSee('HABIS');

        Livewire::test(CatalogPage::class)
            ->set('category', 'hoodie')
            ->assertSee('Cyleron Core Fleece Hoodie 330GSM')
            ->assertDontSee('Cyleron Heavyweight Boxy Tee 240GSM');

        Livewire::test(CatalogPage::class)
            ->set('search', 'Cargo')
            ->assertSee('Cyleron Parachute Cargo Pants')
            ->assertDontSee('Cyleron Core Fleece Hoodie 330GSM');

        Livewire::test(CatalogPage::class)
            ->set('onlyInStock', true)
            ->assertDontSee('Cyleron Archival Washed Tee (Batch 01)');
    }

    public function test_product_detail_renders_variants_and_size_chart(): void
    {
        $product = Product::where('slug', 'cyleron-heavyweight-boxy-tee-240gsm')->firstOrFail();

        $response = $this->get(route('products.show', $product->slug));

        $response->assertOk()
            ->assertSee($product->name)
            ->assertSee($product->material)
            ->assertSee('Lihat Size Chart');
    }
}
