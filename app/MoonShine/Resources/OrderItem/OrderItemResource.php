<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\OrderItem;

use App\Models\OrderItem;
use App\MoonShine\Resources\OrderItem\Pages\OrderItemDetailPage;
use App\MoonShine\Resources\OrderItem\Pages\OrderItemFormPage;
use App\MoonShine\Resources\OrderItem\Pages\OrderItemIndexPage;
use MoonShine\Contracts\Core\PageContract;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\Support\Attributes\Icon;

/**
 * @extends ModelResource<OrderItem, OrderItemIndexPage, OrderItemFormPage, OrderItemDetailPage>
 */
#[Icon('queue-list')]
#[Group('Заказы', 'shopping-bag')]
#[Order(4)]
class OrderItemResource extends ModelResource
{
    protected string $model = OrderItem::class;

    protected string $title = 'Позиции заказов';

    protected string $column = 'product_name';

    /**
     * @return list<class-string<PageContract>>
     */
    protected function pages(): array
    {
        return [
            OrderItemIndexPage::class,
            OrderItemFormPage::class,
            OrderItemDetailPage::class,
        ];
    }

    protected function search(): array
    {
        return ['id', 'product_name', 'product_slug'];
    }
}
