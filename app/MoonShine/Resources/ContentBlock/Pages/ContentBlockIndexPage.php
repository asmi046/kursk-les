<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\ContentBlock\Pages;

use App\MoonShine\Resources\ContentBlock\ContentBlockResource;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Text;

/**
 * @extends IndexPage<ContentBlockResource>
 */
class ContentBlockIndexPage extends IndexPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('Группа', 'group')->sortable(),
            Text::make('Ключ', 'key'),
            Text::make('Заголовок', 'title')->sortable(),
            Text::make('Иконка', 'icon'),
            Number::make('Порядок', 'order')->sortable(),
        ];
    }
}
