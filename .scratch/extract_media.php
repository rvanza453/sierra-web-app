<?php
$dir = __DIR__ . '/media_preview';
if (!is_dir($dir)) mkdir($dir, 0755, true);

$zip = new ZipArchive();
if ($zip->open(__DIR__ . '/../public/storage/luaran/F02_AGUS KURNIA SANDY.docx') === true) {
    for ($i = 0; $i < $zip->numFiles; $i++) {
        $name = $zip->getNameIndex($i);
        if (str_starts_with($name, 'word/media/')) {
            file_put_contents($dir . '/' . basename($name), $zip->getFromIndex($i));
            echo "Extracted: " . basename($name) . "\n";
        }
    }
    $zip->close();
}
