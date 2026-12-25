<?php

namespace App\Services;

use App\Models\AppSetting;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Pengaturan aplikasi yang aman disimpan di database.
 *
 * Hanya kunci pada DEFAULTS yang boleh dibaca dan ditulis. API key, token,
 * password, dan konfigurasi environment tidak pernah disimpan di sini.
 */
class AppSettings
{
    /**
     * @var array<string, array{default: mixed, type: string}>
     */
    public const DEFINITIONS = [
        'announcement_enabled' => ['default' => false, 'type' => 'boolean'],
        'announcement_title' => ['default' => '', 'type' => 'string'],
        'announcement_message' => ['default' => '', 'type' => 'text'],
        'support_email' => ['default' => '', 'type' => 'string'],
    ];

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        $stored = AppSetting::query()
            ->whereIn('key', array_keys(self::DEFINITIONS))
            ->pluck('value', 'key')
            ->all();

        $settings = [];

        foreach (self::DEFINITIONS as $key => $definition) {
            $raw = $stored[$key] ?? null;
            $settings[$key] = $this->cast($definition['type'], $raw, $definition['default']);
        }

        return $settings;
    }

    public function get(string $key): mixed
    {
        return $this->all()[$key] ?? null;
    }

    /**
     * @param  array<string, mixed>  $values
     */
    public function setMany(array $values, ?User $user = null): void
    {
        $allowed = array_intersect_key($values, self::DEFINITIONS);

        DB::transaction(function () use ($allowed, $user): void {
            foreach ($allowed as $key => $value) {
                $type = self::DEFINITIONS[$key]['type'];
                $stored = match ($type) {
                    'boolean' => filter_var($value, FILTER_VALIDATE_BOOLEAN) ? '1' : '0',
                    default => trim((string) $value),
                };

                AppSetting::query()->updateOrCreate(
                    ['key' => $key],
                    [
                        'value' => $stored,
                        'type' => $type,
                        'updated_by' => $user?->id,
                    ],
                );
            }
        });
    }

    private function cast(string $type, mixed $raw, mixed $default): mixed
    {
        if ($raw === null) {
            return $default;
        }

        return match ($type) {
            'boolean' => filter_var($raw, FILTER_VALIDATE_BOOLEAN),
            default => (string) $raw,
        };
    }
}
