<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Menu\Pages;

use App\MoonShine\Resources\Menu\MenuResource;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Pages\Crud\DetailPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Text;

/**
 * @extends DetailPage<MenuResource>
 */
class MenuDetailPage extends DetailPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make(),
            Text::make('Меню', 'menu_name'),
            Text::make('Пункт', 'title'),
            Number::make('Порядок', 'order'),
            BelongsTo::make('Родитель', 'parentItem', 'title', resource: MenuResource::class),
            Text::make('Ссылка', 'lnk'),
        ];
    }
}
