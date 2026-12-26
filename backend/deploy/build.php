<?php

/**
 * Builds deploy/out/supra-cpanel.zip, ready to extract in the cPanel home folder.
 *
 *   php deploy/build.php https://suprememed.net
 *
 * Needs PHP with the zip extension, and Composer. Works on PHP 8.2 even though the site itself needs 8.3+.
 */
$url = rtrim($argv[1] ?? 'https://suprememed.net', '/');
$root = dirname(__DIR__);
$out = __DIR__.'/out';
$stage = sys_get_temp_dir().'/supra-build-'.bin2hex(random_bytes(4));

function add(ZipArchive $zip, string $dir, string $prefix, array $skip = []): void
{
    $files = new RecursiveIteratorIterator(new RecursiveCallbackFilterIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        function ($file) use ($dir, $skip) {
            $path = str_replace('\\', '/', substr($file->getPathname(), strlen($dir) + 1));

            return ! in_array($path, $skip, true);
        }
    ));
    foreach ($files as $file) {
        $name = $prefix.str_replace('\\', '/', substr($file->getPathname(), strlen($dir) + 1));
        $zip->addFile($file->getPathname(), $name);
        // Set modes explicitly: Windows has none to copy, and hosts refuse group-writable PHP files.
        $zip->setExternalAttributesName($name, ZipArchive::OPSYS_UNIX, 0100644 << 16);
        // Already compressed formats: storing them is much faster.
        if (preg_match('/\.(webp|png|jpe?g|pdf)$/', $name)) {
            $zip->setCompressionName($name, ZipArchive::CM_STORE);
        }
    }
}

echo "Installing production packages...\n";
mkdir($stage);
copy("$root/composer.json", "$stage/composer.json");
copy("$root/composer.lock", "$stage/composer.lock");
// Scripts and the class map of app/ are skipped here; Laravel discovers packages on its first request.
passthru('composer install --no-dev --no-scripts --no-interaction --no-progress --quiet --working-dir='.escapeshellarg($stage), $code);
if ($code !== 0) {
    exit("Composer failed.\n");
}

echo "Creating the zip...\n";
is_dir($out) || mkdir($out);
$file = "$out/supra-cpanel.zip";
is_file($file) && unlink($file);
$zip = new ZipArchive;
$zip->open($file, ZipArchive::CREATE) === true || exit("Cannot write $file\n");
foreach (['app', 'config', 'database', 'resources', 'routes'] as $dir) {
    add($zip, "$root/$dir", "supra-app/$dir/", $dir === 'database' ? ['database.sqlite', 'factories'] : []);
}
add($zip, "$stage/vendor", 'supra-app/vendor/');
$zip->addFile("$root/bootstrap/app.php", 'supra-app/bootstrap/app.php');
$zip->addFile("$root/bootstrap/providers.php", 'supra-app/bootstrap/providers.php');
foreach (['artisan', 'composer.json', 'composer.lock', '.env.example'] as $name) {
    $zip->addFile("$root/$name", "supra-app/$name");
}
foreach (['bootstrap/cache', 'storage/app/private', 'storage/framework/cache/data', 'storage/framework/cache/locks', 'storage/framework/sessions', 'storage/framework/views', 'storage/logs'] as $dir) {
    $zip->addFromString("supra-app/$dir/.gitignore", "*\n!.gitignore\n");
}
$zip->addFromString('supra-app/.htaccess', "Require all denied\n");
add($zip, "$root/public", 'public_html/', ['uploads', 'storage']);
$zip->addFile("$root/public/uploads/.htaccess", 'public_html/uploads/.htaccess');
$zip->close() || exit("Could not finish the zip.\n");

// The .env holds secrets and is never part of the zip, so later releases cannot overwrite it.
$env = "$out/env.txt";
if (! is_file($env)) {
    $text = file_get_contents("$root/.env.example");
    $set = [
        'APP_ENV' => 'production',
        'APP_DEBUG' => 'false',
        'APP_KEY' => 'base64:'.base64_encode(random_bytes(32)),
        'APP_URL' => $url,
        'SETUP_TOKEN' => bin2hex(random_bytes(16)),
        'MAIL_MAILER' => 'smtp',
        'MAIL_HOST' => 'mail.'.preg_replace('/^www\./', '', (string) parse_url($url, PHP_URL_HOST)),
        'MAIL_USERNAME' => 'info@suprememed.net',
        'MAIL_PASSWORD' => '"CHANGE_ME"',
    ];
    foreach ($set as $key => $value) {
        $text = preg_replace_callback("/^$key=.*$/m", fn () => "$key=$value", $text);
    }
    $text = preg_replace('/^DB_CONNECTION=sqlite\R(# DB_.*\R)+/m', "DB_CONNECTION=mysql\nDB_HOST=localhost\nDB_DATABASE=CHANGE_ME\nDB_USERNAME=CHANGE_ME\nDB_PASSWORD=\"CHANGE_ME\"\n", $text);
    file_put_contents($env, $text);
    echo "Created $env (private: contains your app key and setup token)\n";
}
printf("Created %s (%.1f MB)\n", $file, filesize($file) / 1048576);

// Remove the temporary folder this script created.
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($stage, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST) as $f) {
    $f->isDir() ? rmdir($f->getPathname()) : unlink($f->getPathname());
}
rmdir($stage);
