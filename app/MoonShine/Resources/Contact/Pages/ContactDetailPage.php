<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Contact\Pages;

use App\MoonShine\Resources\Contact\ContactResource;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Pages\Crud\DetailPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;

/**
 * @extends DetailPage<ContactResource>
 */
class ContactDetailPage extends DetailPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make(),
            Text::make('Ключ', 'name'),
            Text::make('Название', 'title'),
            Text::make('Значение', 'value'),
        ];
    }
}
