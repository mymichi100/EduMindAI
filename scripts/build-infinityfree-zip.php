<?php

/**
 * Membuat ZIP deployment EduMindAI untuk InfinityFree.
 *
 * Pemakaian (dari folder project, di komputer lokal):
 *   php scripts/build-infinityfree-zip.php
 *   php scripts/build-infinityfree-zip.php path/ke/output.zip
 *
 * ZIP berisi isi folder project (bukan foldernya) siap diekstrak ke htdocs:
 * - menyertakan .env produksi dan .htaccess root;
 * - TIDAK menyertakan .env.local, .env contoh, tests, docker, docs internal,
 *   node_modules, cache, log, atau symlink public/storage;
 * - melewati file PHP/HTML/JS/CSS > 1 MB karena ditolak InfinityFree.
 *
 * ZIP berisi .env dengan rahasia produksi. Jangan bagikan ZIP ini.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("CLI only.\n");
}

$root = dirname(__DIR__);
$output = $argv[1] ?? $root.'/dist/EduMindAI-infinityfree.zip';
if (! str_starts_with($output, '/') && ! preg_match('/^[A-Za-z]:[\\\\\\/]/', $output)) {
    $output = $root.'/'.$output;
}

if (! is_file($root.'/.env')) {
    fwrite(STDERR, "ERROR: .env produksi tidak ditemukan di $root/.env\n");
    exit(1);
}
if (! is_file($root.'/.htaccess')) {
    fwrite(STDERR, "ERROR: .htaccess root tidak ditemukan.\n");
    exit(1);
}

// Pastikan .env adalah konfigurasi produksi, bukan konfigurasi lokal.
$prodEnv = (string) file_get_contents($root.'/.env');
if (! preg_match('/^APP_ENV=production\s*$/m', $prodEnv)) {
    fwrite(STDERR, "ERROR: APP_ENV di .env bukan production. ZIP dibatalkan.\n");
    exit(1);
}

if (! class_exists('ZipArchive')) {
    fwrite(STDERR, "ERROR: ekstensi PHP zip tidak aktif.\n");
    exit(1);
}

$dir = dirname($output);
if (! is_dir($dir) && ! mkdir($dir, 0775, true)) {
    fwrite(STDERR, "ERROR: tidak dapat membuat folder $dir\n");
    exit(1);
}
if (is_file($output)) {
    unlink($output);
}

// Folder di root project yang tidak diunggah.
$skipRootDirs = [
    '.git', '.freebuff', '.agents', '.claude', '.cursor', '.idea', '.vscode',
    'node_modules', 'tests', 'docker', 'scripts', 'dist', 'storage', 'bootstrap',
];

// File di root project yang tidak diunggah.
$skipRootFiles = [
    '.env.local', '.env.example', '.env.production.example',
    '.dockerignore', 'Dockerfile', '.editorconfig', '.gitattributes',
    '.npmrc', 'phpunit.xml', '.phpunit.result.cache', 'package.json',
    'package-lock.json', 'vite.config.js', 'boost.json',
];

// Batas ukuran file PHP/HTML/JS/CSS di InfinityFree (1 MB).
const MAX_CODE_FILE_BYTES = 1024 * 1024;

$zip = new ZipArchive();
if ($zip->open($output, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    fwrite(STDERR, "ERROR: gagal membuat ZIP $output\n");
    exit(1);
}

$added = 0;
$skippedLarge = [];

$addEmptyDir = static function (string $path) use ($zip): void {
    $zip->addEmptyDir($path);
};

// Folder kosong penting agar Laravel tetap dapat menulis di hosting.
foreach ([
    'bootstrap/cache',
    'storage/app/private',
    'storage/app/public',
    'storage/framework/cache/data',
    'storage/framework/cache/locks',
    'storage/framework/sessions',
    'storage/framework/views',
    'storage/logs',
] as $emptyDir) {
    $addEmptyDir($emptyDir);
}

$iterator = new RecursiveIteratorIterator(
    new RecursiveCallbackFilterIterator(
        new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
        static function (SplFileInfo $file, string $path) use ($root, $skipRootDirs): bool {
            $relative = ltrim(str_replace('\\', '/', substr($path, strlen($root))), '/');
            $parts = explode('/', $relative);
            $top = $parts[0];

            if (in_array($top, $skipRootDirs, true)) {
                return false;
            }

            return true;
        }
    ),
    RecursiveIteratorIterator::LEAVES_ONLY
);

$rootPrefix = rtrim(str_replace('\\', '/', $root), '/').'/';

foreach ($iterator as $file) {
    /** @var SplFileInfo $file */
    if (! $file->isFile()) {
        continue;
    }
    if ($file->isLink()) {
        continue;
    }

    $full = str_replace('\\', '/', $file->getPathname());
    $relative = substr($full, strlen($rootPrefix));

    // File yang dikecualikan di root.
    if (! str_contains($relative, '/') && in_array($relative, $skipRootFiles, true)) {
        continue;
    }
    // Dokumentasi Markdown dan file dokumentasi internal.
    if (str_ends_with(strtolower($relative), '.md')) {
        continue;
    }
    // Symlink / folder storage publik lokal (hosting memakai rewrite .htaccess).
    if ($relative === 'public/storage' || str_starts_with($relative, 'public/storage/')) {
        continue;
    }
    // Cache, sesi, log, dan hasil kompilasi lokal.
    if (str_starts_with($relative, 'storage/')) {
        continue;
    }
    if (preg_match('#^bootstrap/cache/.*\.php$#', $relative)) {
        continue;
    }
    if ($relative === 'public/hot' || $relative === 'public/fonts-manifest.dev.json') {
        continue;
    }
    if (str_starts_with($relative, 'database/sql/')) {
        // Dump SQL lama tidak dipakai saat runtime.
        continue;
    }

    $ext = strtolower($file->getExtension());
    $isCodeFile = in_array($ext, ['php', 'html', 'htm', 'js', 'css'], true);

    if ($isCodeFile && $file->getSize() > MAX_CODE_FILE_BYTES) {
        $skippedLarge[] = $relative.' ('.$file->getSize().' bytes)';
        continue;
    }
    if ($file->getSize() > 10 * 1024 * 1024) {
        $skippedLarge[] = $relative.' ('.$file->getSize().' bytes)';
        continue;
    }

    $zip->addFile($full, $relative);
    $added++;
}

$zip->close();

$sizeMb = round(filesize($output) / 1048576, 2);
echo "ZIP dibuat: $output\n";
echo "Jumlah file: $added (".$sizeMb." MB)\n";
echo "Termasuk: .env produksi, .htaccess root, public/build, vendor (tanpa paket dev).\n";
echo "Tidak termasuk: .env.local, tests, node_modules, cache, log, docs.\n";
if ($skippedLarge) {
    echo "Dilewati karena > 1 MB / batas hosting:\n";
    foreach ($skippedLarge as $item) {
        echo " - $item\n";
    }
}
echo "PENTING: ZIP ini berisi .env dengan rahasia produksi. Jangan dibagikan.\n";
