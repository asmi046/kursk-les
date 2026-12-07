<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ContentBlock extends Model
{
    public $fillable = [
        'group',
        'key',
        'title',
        'value',
        'icon',
        'order',
        'data',
    ];

    protected $casts = [
        'data' => 'array',
    ];

    /**
     * Дефолт для колонки group: без него на новых записях Eloquent принимает
     * статический метод group() за связь и падает при чтении атрибута.
     *
     * @var array<string, string>
     */
    protected $attributes = [
        'group' => '',
    ];

    public static function group(string $group): Collection
    {
        $cacheKey = "content_blocks_{$group}";

        $items = Cache::rememberForever($cacheKey, function () use ($group) {
            return self::where('group', $group)->orderBy('order')->get()->toArray();
        });

        return self::hydrate($items);
    }
}
