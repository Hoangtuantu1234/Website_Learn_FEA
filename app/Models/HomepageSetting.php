<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSetting extends Model
{
    protected $fillable = ['key', 'value'];

    protected function casts(): array
    {
        return ['value' => 'array'];
    }

    public static function content(): array
    {
        $values = static::query()
            ->whereIn('key', ['banner', 'hero_section', 'announcement'])
            ->pluck('value', 'key');

        return [
            'banner' => $values['banner'] ?? $values['hero_section'] ?? null,
            'announcement' => $values['announcement'] ?? null,
        ];
    }
}
