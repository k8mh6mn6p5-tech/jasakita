<?php

// Jalankan hanya dari terminal, pada salinan lokal aplikasi.
if (PHP_SAPI !== 'cli') {
    exit;
}
chdir(__DIR__);
function stopDemo(string $why): never
{
    fwrite(STDERR, $why.PHP_EOL);
    exit(1);
}
function artisanDemo(string $command): void
{
    passthru(escapeshellarg(PHP_BINARY).' artisan '.$command, $code);
    if ($code !== 0) {
        stopDemo('Perintah gagal. Periksa panduan README.md.');
    }
}
if (PHP_VERSION_ID < 80401) {
    stopDemo('Gunakan PHP CLI 8.4.1 atau lebih baru.');
}
foreach (['pdo_sqlite', 'mbstring', 'openssl', 'fileinfo'] as $ext) {
    if (! extension_loaded($ext)) {
        stopDemo("Aktifkan ekstensi PHP $ext.");
    }
}
if (! file_exists('vendor/autoload.php')) {
    stopDemo('Jalankan composer install terlebih dahulu.');
}
if (! file_exists('.env') && ! copy('.env.example', '.env')) {
    stopDemo('Tidak dapat menyalin konfigurasi.');
}
$config = file_get_contents('.env');
if (! preg_match('/^APP_ENV=local\s*$/m', $config) || ! preg_match('/^DB_CONNECTION=sqlite\s*$/m', $config) || preg_match('/^(DB_DATABASE|DB_URL)=.+$/m', $config)) {
    stopDemo('Peluncur ini hanya untuk SQLite lokal bawaan. Untuk konfigurasi lain gunakan php artisan serve.');
}
if (preg_match('/^APP_KEY=[ \t]*$/m', $config)) {
    artisanDemo('key:generate');
}
$file = 'database/database.sqlite';
if (! file_exists($file)) {
    if (is_file('docs/demo.sqlite')) {
        if (! copy('docs/demo.sqlite', $file)) {
            stopDemo('Gagal menyalin cadangan.');
        }
    } elseif (! touch($file)) {
        stopDemo('Gagal membuat database.');
    }
}
artisanDemo('migrate --no-interaction');
$db = new PDO('sqlite:'.$file);
if (! $db->query('select count(*) from users')->fetchColumn() && ! $db->query('select count(*) from categories')->fetchColumn()) {
    artisanDemo('db:seed --no-interaction');
}
$db = null;
echo "Data demo siap. Buka alamat yang ditampilkan server. Tekan Ctrl+C untuk berhenti.\n";
if (! in_array('--setup', $argv, true)) {
    artisanDemo('serve --host=127.0.0.1 --port=8000');
}
