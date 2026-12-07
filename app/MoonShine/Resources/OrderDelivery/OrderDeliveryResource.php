<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\OrderDelivery;

use App\Models\OrderDelivery;
use App\MoonShine\Resources\OrderDelivery\Pages\OrderDeliveryDetailPage;
use App\MoonShine\Resources\OrderDelivery\Pages\OrderDeliveryFormPage;
use App\MoonShine\Resources\OrderDelivery\Pages\OrderDeliveryIndexPage;
use MoonShine\Contracts\Core\PageContract;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\Support\Attributes\Icon;

/**
 * @extends ModelResource<OrderDelivery, OrderDeliveryIndexPage, OrderDeliveryFormPage, OrderDeliveryDetailPage>
 */
#[Icon('truck')]
#[Group('Заказы', 'shopping-bag')]
#[Order(5)]
class OrderDeliveryResource extends ModelResource
{
    protected string $model = OrderDelivery::class;

    protected string $title = 'Доставка заказов';

    protected string $column = 'city';

    /**
     * @return list<class-string<PageContract>>
     */
    protected function pages(): array
    {
        return [
            OrderDeliveryIndexPage::class,
            OrderDeliveryFormPage::class,
            OrderDeliveryDetailPage::class,
        ];
    }

    protected function search(): array
    {
        return ['id', 'city', 'pickup_point_address'];
    }
}
