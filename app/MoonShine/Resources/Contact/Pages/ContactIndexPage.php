<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Contact\Pages;

use App\MoonShine\Resources\Contact\ContactResource;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;

/**
 * @extends IndexPage<ContactResource>
 */
class ContactIndexPage extends IndexPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('Ключ', 'name')->sortable(),
            Text::make('Название', 'title'),
            Text::make('Значение', 'value'),
        ];
    }

    /**
     * @return list<FieldContract>
     */
    protected function filters(): iterable
    {
        return [
            Text::make('Ключ', 'name'),
            Text::make('Название', 'title'),
        ];
    }
}
