<?php

declare(strict_types=1);

use App\Models\Order;
use App\Models\OrderDelivery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use MoonShine\Laravel\Models\MoonshineUser;
use MoonShine\Laravel\Models\MoonshineUserRole;

uses(RefreshDatabase::class);

it('renders the order form page with delivery block', function () {
    $role = MoonshineUserRole::query()->create(['name' => 'Admin']);
    $user = MoonshineUser::query()->create([
        'name' => 'Admin',
        'email' => 'admin@test.local',
        'password' => bcrypt('secret'),
        'moonshine_user_role_id' => $role->id,
    ]);

    $order = Order::query()->create([
        'name' => 'Тест',
        'phone' => '+79000000000',
        'items_summ' => 100,
        'delivery_price' => 210,
        'total_summ' => 310,
    ]);

    OrderDelivery::query()->create([
        'order_id' => $order->id,
        'provider' => 'cdek',
        'method' => 'pickup',
        'price' => 210,
        'city' => 'Москва',
        'delivery_date_range' => [null, null],
        'raw_data' => [
            'tariff' => ['tariff_code' => 136, 'delivery_date_range' => ['min' => '2026-12-16', 'max' => '2026-12-22']],
            'selectedCity' => ['city' => 'Москва', 'code' => 44],
        ],
    ]);

    $response = $this->actingAs($user, 'moonshine')->get("/les_admin_panel/resource/order-resource/order-form-page/{$order->id}");

    $response->assertOk()
        ->assertSee('Ожидает оплаты');

    expect($order->refresh()->payment_status_text)->toBe('Ожидает оплаты');
});

it('renders russian payment status on order detail page and syncs status text', function () {
    $role = MoonshineUserRole::query()->create(['name' => 'Admin']);
    $user = MoonshineUser::query()->create([
        'name' => 'Admin',
        'email' => 'admin@test.local',
        'password' => bcrypt('secret'),
        'moonshine_user_role_id' => $role->id,
    ]);

    $order = Order::query()->create([
        'name' => 'Тест',
        'phone' => '+79000000000',
        'items_summ' => 100,
        'delivery_price' => 0,
        'total_summ' => 100,
        'payment_status' => 'succeeded',
    ]);

    $this->actingAs($user, 'moonshine')
        ->get("/les_admin_panel/resource/order-resource/order-detail-page/{$order->id}")
        ->assertOk()
        ->assertSee('Оплачен');

    $order->update(['payment_status' => 'canceled']);

    expect($order->refresh()->payment_status_text)->toBe('Отменён');
});
