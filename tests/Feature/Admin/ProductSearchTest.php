<?php

use App\Models\Product;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests are redirected to the login page', function () {
    $this->get(route('admin.products.index'))
        ->assertRedirect(route('login'));
});

test('unverified users are redirected to email verification', function () {
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->get(route('admin.products.index'))
        ->assertRedirect(route('verification.notice'));
});

test('the catalog lists products alphabetically with catalog stats', function () {
    Product::factory()->create([
        'name' => 'Zeta Jacket',
        'category' => 'Jackets',
        'stock' => 10,
        'is_active' => true,
    ]);
    Product::factory()->create([
        'name' => 'Alpha Tee',
        'category' => 'T-Shirts',
        'stock' => 2,
        'is_active' => true,
    ]);
    Product::factory()->inactive()->outOfStock()->create([
        'name' => 'Beta Hoodie',
        'category' => 'T-Shirts',
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('admin.products.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/Products')
            ->has('products.data', 3)
            ->where('products.data.0.name', 'Alpha Tee')
            ->where('products.total', 3)
            ->where('filters.q', '')
            ->where('stats', [
                'total' => 3,
                'active' => 2,
                'lowStock' => 2,
                'categories' => 2,
            ]));
});

test('products can be searched by name', function () {
    $tee = Product::factory()->create(['name' => 'Essential Cotton Tee']);
    Product::factory()->create(['name' => 'Heavyweight Hoodie']);

    $this->actingAs(User::factory()->create())
        ->get(route('admin.products.index', ['q' => 'cotton']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('products.data', 1)
            ->where('products.data.0.id', $tee->id)
            ->where('products.total', 1)
            ->where('filters.q', 'cotton'));
});

test('products can be searched by sku', function () {
    $jacket = Product::factory()->create(['sku' => 'FB-JKT-3001']);
    Product::factory()->create(['sku' => 'FB-TEE-1001']);

    $this->actingAs(User::factory()->create())
        ->get(route('admin.products.index', ['q' => 'JKT']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('products.data', 1)
            ->where('products.data.0.id', $jacket->id));
});

test('products can be searched by category', function () {
    $denim = Product::factory()->create(['category' => 'Denim']);
    Product::factory()->create(['category' => 'Footwear']);

    $this->actingAs(User::factory()->create())
        ->get(route('admin.products.index', ['q' => 'denim']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('products.data', 1)
            ->where('products.data.0.id', $denim->id));
});

test('products can be searched by description and terms are trimmed', function () {
    $hoodie = Product::factory()->create([
        'name' => 'Pullover',
        'description' => 'Brushed-back fleece with a kangaroo pocket.',
    ]);
    Product::factory()->create([
        'name' => 'Sneakers',
        'description' => 'Vulcanized rubber sole.',
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('admin.products.index', ['q' => '  Kangaroo  ']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('products.data', 1)
            ->where('products.data.0.id', $hoodie->id)
            ->where('filters.q', 'Kangaroo'));
});

test('search returns an empty catalog when nothing matches', function () {
    Product::factory()->count(3)->create();

    $this->actingAs(User::factory()->create())
        ->get(route('admin.products.index', ['q' => 'nonexistent']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('products.data', 0)
            ->where('products.total', 0)
            ->where('filters.q', 'nonexistent'));
});

test('short search terms still match', function () {
    $tee = Product::factory()->create(['name' => 'Oversized Tee']);
    Product::factory()->create(['name' => 'Wool Beanie']);

    $this->actingAs(User::factory()->create())
        ->get(route('admin.products.index', ['q' => 'ee']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('products.data', 1)
            ->where('products.data.0.id', $tee->id));
});
