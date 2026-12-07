<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\ContentBlock\Pages;

use App\MoonShine\Resources\ContentBlock\ContentBlockResource;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Laravel\Pages\Crud\DetailPage;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Json;
use MoonShine\UI\Fields\Number;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Textarea;

/**
 * @extends DetailPage<ContentBlockResource>
 */
class ContentBlockDetailPage extends DetailPage
{
    /**
     * @return list<FieldContract>
     */
    protected function fields(): iterable
    {
        return [
            ID::make(),
            Text::make('Группа', 'group'),
            Text::make('Ключ', 'key'),
            Text::make('Заголовок', 'title'),
            Textarea::make('Текст', 'value'),
            Text::make('Иконка', 'icon'),
            Number::make('Порядок', 'order'),
            Json::make('Доп. данные', 'data')->keyValue(),
        ];
    }
}
