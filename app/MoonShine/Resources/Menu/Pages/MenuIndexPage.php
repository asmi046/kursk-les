<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Menu\Pages;

use App\Models\Menu\Menu;
use App\MoonShine\Resources\Menu\MenuResource;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Select;
use MoonShine\UI\Fields\Text;

/**
 * @extends IndexPage<MenuResource>
 */
class MenuIndexPage extends IndexPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('Меню', 'menu_name')->sortable(),
            Text::make('Пункт', 'title')->sortable(),
            Number::make('Порядок', 'order')->sortable(),
            BelongsTo::make('Родитель', 'parentItem', 'title', resource: MenuResource::class),
            Text::make('Ссылка', 'lnk'),
        ];
    }

    /**
     * @return list<FieldContract>
     */
    protected function filters(): iterable
    {
        return [
            Select::make('Меню', 'menu_name')->options(
                Menu::query()->select('menu_name')->distinct()->orderBy('menu_name')->pluck('menu_name', 'menu_name')->all()
            ),
            Text::make('Пункт', 'title'),
            Text::make('Ссылка', 'lnk'),
        ];
    }
}
