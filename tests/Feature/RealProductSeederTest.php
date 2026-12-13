<?php

use App\Models\Product;
use Database\Seeders\RealProductSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('real product seeder creates test product with 1 ruble price', function () {
    Storage::fake('public');

    $this->seed(RealProductSeeder::class);

    $product = Product::where('slug', 'test-nabor-razdelochnyh-dosok-3-v-1')->firstOrFail();

    expect($product->price)->toBe('1.00')
        ->and($product->title)->toStartWith('[ТЕСТ]')
        ->and($product->model)->toBe('TEST-1706481110')
        ->and($product->img)->toBe('1706481110.webp')
        ->and($product->colors)->not->toBeEmpty();

    Storage::disk('public')->assertExists('1706481110.webp');
});
