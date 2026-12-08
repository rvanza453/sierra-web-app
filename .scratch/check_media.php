<?php
foreach (glob(__DIR__ . '/../public/storage/luaran/*.docx') as $f) {
    echo basename($f) . ":\n";
    $zip = new ZipArchive();
    if ($zip->open($f) === true) {
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            if (str_starts_with($name, 'word/media/')) {
                echo "  - {$name}\n";
            }
        }
        $zip->close();
    }
}
