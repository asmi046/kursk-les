<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\ContentBlock\Pages;

use App\MoonShine\Resources\ContentBlock\ContentBlockResource;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Json;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;

/**
 * @extends FormPage<ContentBlockResource>
 */
class ContentBlockFormPage extends FormPage
{
    /**
     * @return list<ComponentContract|FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            Box::make([
                ID::make(),
                Text::make('Группа', 'group')->required(),
                Text::make('Ключ', 'key')->required(),
                Text::make('Заголовок', 'title'),
                Textarea::make('Текст', 'value'),
                Text::make('Иконка', 'icon'),
                Number::make('Порядок', 'order'),
                Json::make('Доп. данные', 'data')->keyValue()->vertical(),
            ]),
        ];
    }

    protected function rules(DataWrapperContract $item): array
    {
        return [
            'group' => ['required', 'string'],
            'key' => ['required', 'string'],
            'order' => ['nullable', 'integer'],
        ];
    }
}
