<?php

/**
 * Convierte las ilustraciones de deploy/flyers/eventos/*.html en imágenes JPG de 1200×1100
 * y las copia a migrations/eventos/, de donde las toma la migración.
 *
 *   C:\xampp\php\php.exe deploy/flyers/eventos/generar.php
 */

$edge = 'C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe';
$carpeta = __DIR__;
$destino = dirname(__DIR__, 3) . '/migrations/eventos';
@mkdir($destino, 0777, true);

foreach (['quince', 'casamiento', 'empresa'] as $nombre) {
    $png = "$carpeta/$nombre.png";
    @unlink($png);
    for ($intento = 1; $intento <= 4 && !is_file($png); $intento++) {
        $cmd = sprintf(
            '"%s" --headless --disable-gpu --hide-scrollbars --force-device-scale-factor=1 --window-size=1200,1100 --virtual-time-budget=15000 --screenshot="%s" "file:///%s"',
            $edge, $png, str_replace('\\', '/', "$carpeta/$nombre.html")
        );
        exec($cmd . ' 2>&1');
    }
    if (!is_file($png)) {
        echo "FALLÓ   $nombre\n";
        continue;
    }
    imagejpeg(imagecreatefrompng($png), "$destino/$nombre.jpg", 90);
    echo "listo   $nombre\n";
}
