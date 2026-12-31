<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Symfony\Component\Process\Process;
use Throwable;

/**
 * Sumber tunggal versi aplikasi.
 *
 * Versi tidak lagi diisi manual: nilainya dibaca otomatis dari riwayat git
 * (tag terakhir + jumlah commit), sehingga setiap commit/perilisan baru
 * langsung menaikkan nomor versi beserta "build" (versionCode Android).
 */
class AppVersion
{
    /**
     * @return array{version: string, build: int, commit: ?string, released_at: ?string}
     */
    public static function info(): array
    {
        // Kunci cache mengikuti mtime .git/HEAD, jadi versi baru langsung terbaca
        // begitu ada commit/pull tanpa perlu menunggu atau membersihkan cache manual.
        $fingerprint = (string) (@filemtime(base_path('.git/HEAD')) ?: 0);

        return Cache::remember('app.version.'.$fingerprint, now()->addDay(), fn (): array => self::detect());
    }

    public static function version(): string
    {
        return self::info()['version'];
    }

    public static function build(): int
    {
        return self::info()['build'];
    }

    /**
     * Versi lengkap untuk ditampilkan, mis. "1.0.12 (build 12)".
     */
    public static function label(): string
    {
        $info = self::info();

        return $info['build'] > 0 ? $info['version'].' (build '.$info['build'].')' : $info['version'];
    }

    /**
     * @return array{version: string, build: int, commit: ?string, released_at: ?string}
     */
    private static function detect(): array
    {
        // Baca lewat config (bukan env langsung) agar tetap benar saat config di-cache.
        $fromEnv = config('app.version');

        if (is_string($fromEnv) && trim($fromEnv) !== '') {
            return [
                'version' => trim($fromEnv),
                'build' => (int) config('app.build', 0),
                'commit' => null,
                'released_at' => null,
            ];
        }

        return self::fromGit() ?? self::fromFile() ?? [
            'version' => '1.0.0',
            'build' => 0,
            'commit' => null,
            'released_at' => null,
        ];
    }

    /**
     * @return array{version: string, build: int, commit: ?string, released_at: ?string}|null
     */
    private static function fromGit(): ?array
    {
        if (! is_dir(base_path('.git'))) {
            return null;
        }

        $commits = self::run(['git', 'rev-list', '--count', 'HEAD']);

        if ($commits === null || ! ctype_digit($commits)) {
            return null;
        }

        $build = (int) $commits;
        $tag = self::run(['git', 'describe', '--tags', '--abbrev=0']);

        if ($tag !== null && preg_match('/^v?(\d+(?:\.\d+)*)$/', $tag, $matches) === 1) {
            $base = $matches[1];
            $sinceTag = self::run(['git', 'rev-list', '--count', $tag.'..HEAD']);
            $patch = $sinceTag !== null && ctype_digit($sinceTag) ? (int) $sinceTag : 0;
        } else {
            // Belum ada tag rilis: pakai 1.0.<jumlah commit> agar tetap naik otomatis.
            $base = '1.0';
            $patch = $build;
        }

        return [
            'version' => $base.'.'.$patch,
            'build' => $build,
            'commit' => self::run(['git', 'rev-parse', '--short', 'HEAD']),
            'released_at' => self::run(['git', 'log', '-1', '--format=%cI']),
        ];
    }

    /**
     * Cadangan bila folder .git tidak ikut ter-deploy: file VERSION di root proyek.
     *
     * @return array{version: string, build: int, commit: ?string, released_at: ?string}|null
     */
    private static function fromFile(): ?array
    {
        $file = base_path('VERSION');

        if (! is_file($file)) {
            return null;
        }

        $contents = trim((string) @file_get_contents($file));

        if ($contents === '') {
            return null;
        }

        // Format: "1.0.12" atau "1.0.12 12".
        $parts = preg_split('/\s+/', $contents) ?: [];
        $version = $parts[0];
        $build = isset($parts[1]) && ctype_digit($parts[1]) ? (int) $parts[1] : 0;

        return [
            'version' => $version,
            'build' => $build,
            'commit' => null,
            'released_at' => is_file($file) ? gmdate('c', (int) filemtime($file)) : null,
        ];
    }

    /**
     * @param  list<string>  $command
     */
    private static function run(array $command): ?string
    {
        try {
            $process = new Process($command, base_path(), timeout: 5);
            $process->run();

            return $process->isSuccessful() ? trim($process->getOutput()) : null;
        } catch (Throwable) {
            return null;
        }
    }
}
