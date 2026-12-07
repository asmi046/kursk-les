<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\Contact\Pages;

use App\MoonShine\Resources\Contact\ContactResource;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;

/**
 * @extends FormPage<ContactResource>
 */
class ContactFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Text::make('Ключ', 'name')->required(),
                Text::make('Название', 'title'),
                Text::make('Значение', 'value')->required(),
            ]),
        ];
    }

    protected function rules(DataWrapperContract $item): array
    {
        return [
            'name' => ['required', 'string'],
            'value' => ['required', 'string'],
        ];
    }
}
