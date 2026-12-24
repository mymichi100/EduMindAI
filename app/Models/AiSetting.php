<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

#[Fillable(['key', 'value'])]
class AiSetting extends Model
{
    /**
     * Cache bersama (bukan properti statis) agar perubahan dari panel admin
     * langsung terbaca juga oleh proses queue worker yang berjalan lama.
     */
    private const CACHE_KEY = 'ai.settings';

    private const CACHE_TTL_SECONDS = 300;

    public static function value(string $key, ?string $default = null): ?string
    {
        $values = self::allValues();

        return array_key_exists($key, $values) ? $values[$key] : $default;
    }

    public static function put(string $key, ?string $value): void
    {
        self::query()->updateOrCreate(['key' => $key], ['value' => $value]);

        self::flushCache();
    }

    /**
     * @return array<string, string>
     */
    public static function allValues(): array
    {
        return Cache::remember(
            self::CACHE_KEY,
            now()->addSeconds(self::CACHE_TTL_SECONDS),
            fn (): array => self::query()
                ->pluck('value', 'key')
                ->map(fn ($value): string => (string) $value)
                ->all(),
        );
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
