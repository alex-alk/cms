<?php

function tui_download_hotels(PDO $pdo, int $importId): void
{
    echo "Pornim importul TUI. Import ID: {$importId}\n";

    // Aici vom implementa request-urile API,
    // parsarea și salvarea hotelurilor în staging.

    sleep(2);

    echo "Importul TUI s-a terminat.\n";
}