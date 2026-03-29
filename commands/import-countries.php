<?php
require 'database/connection.php';

$pathCountryInfo = 'data/countryInfo.txt';
$pathAlternateNames = 'data/alternateNamesV2.txt';

echo "\n==> 1. Mapping ids\n";
$idToIso = [];
$handle = fopen($pathCountryInfo, "r");
while (($line = fgets($handle)) !== false) {
    if (str_starts_with($line, '#')) {
        continue;
    }
    $cols = explode("\t", $line);
    if (isset($cols[16])) {
        $idToIso[(int)$cols[16]] = $cols[0];
    }
}
fclose($handle);

echo "==> 2. Reading alternateNames.txt\n";
$fileSize = filesize($pathAlternateNames);
$handle = fopen($pathAlternateNames, "r");
$data = [];
$bytesRead = 0;
$countLines = 0;

while (($line = fgets($handle)) !== false) {
    $lineLength = strlen($line);
    $bytesRead += $lineLength;
    $countLines++;

    // Progress bar
    if ($countLines % 50000 === 0) {
        $percent = round(($bytesRead / $fileSize) * 100);
        echo "\rProcessing: $percent% ($countLines lines read)...";
    }

    $cols = explode("\t", $line);
    $geonameId = (int)($cols[1] ?? 0);

    if (isset($idToIso[$geonameId])) {
        $iso = $idToIso[$geonameId];
        $lang = $cols[2];
        $name = trim($cols[3]);
        $isPreferred = ($cols[4] ?? '0') === '1';
        $isHistoric  = ($cols[7] ?? '0') === '1';

        if ($isHistoric) {
            continue;
        }

        if ($lang === 'ro' || $lang === 'en') {
            if ($isPreferred || !isset($data[$iso][$lang])) {
                $data[$iso][$lang] = $name;
            }
        }
    }
}
fclose($handle);
echo "\nReading done. Total countries: " . count($data) . "\n";

echo "==> 3. Saving in db\n";

$sql = 'INSERT INTO catalog_countries (cc, name, name_ro) 
    VALUES (:cc, :name, :name_ro)
    ON DUPLICATE KEY UPDATE 
    name = VALUES(name), 
    name_ro = VALUES(name_ro)';

$stmt = $pdo->prepare($sql);

$pdo->beginTransaction();
$i = 0;

foreach ($data as $iso => $names) {
    $nameEn = $names['en'] ?? $iso;
    $nameRo = $names['ro'] ?? $nameEn;

    $stmt->execute([
        'cc'      => $iso,
        'name' => $nameEn,
        'name_ro' => $nameRo
    ]);

    $i++;
    if ($i % 50 === 0 || $i === count($data)) {
        $pdo->commit();
        $pdo->beginTransaction();
        echo "\rCountries saved in DB: $i/" . count($data);
    }
}
echo "\n\nImport done!\n";
