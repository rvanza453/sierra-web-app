<?php
foreach (glob(__DIR__ . '/../public/storage/luaran/*.docx') as $f) {
    echo "========================================\n";
    echo "FILE: " . basename($f) . "\n";
    echo "========================================\n";
    $zip = new ZipArchive();
    if ($zip->open($f) === true) {
        $xml = $zip->getFromName('word/document.xml');
        $zip->close();
        $xml = str_replace(['</w:p>', '</w:tr>', '</w:tc>'], ["\n", "\n", "\t"], $xml);
        $text = html_entity_decode(strip_tags($xml), ENT_QUOTES | ENT_XML1, 'UTF-8');
        $lines = array_values(array_filter(array_map('trim', explode("\n", $text))));
        echo implode("\n", array_slice($lines, 0, 120)) . "\n\n";
    }
}
