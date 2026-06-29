<?php
$packageName = 'pkg_canonicalurls.zip';
if (file_exists($packageName)) {
    unlink($packageName);
}

if (!is_dir('packages')) {
    mkdir('packages');
} else {
    // clean packages
    $files = glob('packages/*');
    foreach($files as $file){
        if(is_file($file)) unlink($file);
    }
}

function zipFolder($folder, $zipFile) {
    $zip = new ZipArchive();
    if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
        die("Cannot open <$zipFile>\n");
    }
    
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($folder),
        RecursiveIteratorIterator::LEAVES_ONLY
    );
    
    foreach ($files as $name => $file) {
        if (!$file->isDir()) {
            $filePath = $file->getRealPath();
            $relativePath = substr($filePath, strlen(realpath($folder)) + 1);
            $relativePath = str_replace('\\', '/', $relativePath); // Ensure forward slashes
            $zip->addFile($filePath, $relativePath);
        }
    }
    $zip->close();
}

zipFolder('com_canonicalurlsfromsitemap', 'packages/com_canonicalurlsfromsitemap.zip');
zipFolder('plg_system_canonicalurls', 'packages/plg_system_canonicalurls.zip');

$pkgZip = new ZipArchive();
if ($pkgZip->open($packageName, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
    die("Cannot open <$packageName>\n");
}

$pkgZip->addFile('pkg_canonicalurls.xml', 'pkg_canonicalurls.xml');
$pkgZip->addFile('packages/com_canonicalurlsfromsitemap.zip', 'packages/com_canonicalurlsfromsitemap.zip');
$pkgZip->addFile('packages/plg_system_canonicalurls.zip', 'packages/plg_system_canonicalurls.zip');
$pkgZip->close();

echo "Paczka instalacyjna $packageName zostala pomyslnie utworzona za pomoca PHP!\n";
