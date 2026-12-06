<?php
$z = new ZipArchive();
$z->open('docs/LUXEHOMES_User_Guide.pptx');
echo "Files in PPTX: " . $z->numFiles . "\n";
for ($i = 0; $i < min($z->numFiles, 40); $i++) {
    $s = $z->statIndex($i);
    echo sprintf("  %-55s %s KB\n", $s['name'], number_format($s['size']/1024, 1));
}
$z->close();
