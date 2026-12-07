<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Menu\Pages;

use App\MoonShine\Resources\Menu\MenuResource;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Text;

/**
 * @extends FormPage<MenuResource>
 */
class MenuFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Text::make('Меню', 'menu_name')->required(),
                Text::make('Пункт', 'title')->required(),
                Number::make('Порядок', 'order'),
                BelongsTo::make('Родитель', 'parentItem', 'title', resource: MenuResource::class),
                Text::make('Ссылка', 'lnk'),
            ]),
        ];
    }

    protected function rules(DataWrapperContract $item): array
    {
        return [
            'menu_name' => ['required', 'string'],
            'title' => ['required', 'string'],
            'order' => ['nullable', 'integer'],
        ];
    }
}
