<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Order\Pages;

use App\Models\Order;
use App\MoonShine\Resources\Order\OrderResource;
use App\Services\YooKassaService;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Text;

/**
 * @extends IndexPage<OrderResource>
 */
class OrderIndexPage extends IndexPage
{
    protected bool $isLazy = true;

    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('Имя', 'name')->sortable(),
            Text::make('Телефон', 'phone'),
            Text::make('E-mail', 'email'),
            Number::make('Сумма товаров', 'items_summ')->sortable(),
            Number::make('Доставка', 'delivery_price'),
            Number::make('Итого', 'total_summ')->sortable(),
            Text::make(
                'Статус оплаты',
                'payment_status',
                fn (Order $original): ?string => YooKassaService::statusText($original->payment_status),
            ),
            Date::make('Создан', 'created_at')->format('d.m.Y H:i')->sortable(),
        ];
    }

    /**
     * @return list<FieldContract>
     */
    protected function filters(): iterable
    {
        return [
            Text::make('Имя', 'name'),
            Text::make('Телефон', 'phone'),
            Text::make('E-mail', 'email'),
            Select::make('Статус оплаты', 'payment_status')->options(YooKassaService::statusOptions()),
            Date::make('Дата создания', 'created_at')->format('Y-m-d'),
        ];
    }
}
