<?php

/**
 * Arma un flyer (1600×1200) por cada plato de la lista y lo deja en deploy/flyers/comidas/.
 * Usa Microsoft Edge sin ventana para sacar la imagen.
 *
 *   C:\xampp\php\php.exe deploy/flyers/generar.php            todos
 *   C:\xampp\php\php.exe deploy/flyers/generar.php lechon     solo uno
 *
 * Los platos y precios están en la lista de abajo: cambiás un precio, corrés el comando y listo.
 */

const EDGE = 'C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe';

// [slug, nombre, precio, unidad]
$platos = [
    ['vitel-tone', 'Vitel toné', '45.000', 'el kilo'],
    ['matambre-arrollado', 'Matambre arrollado', '70.000', ''],
    ['arrollado-de-pollo', 'Arrollado de pollo', '40.000', ''],
    ['lengua-a-la-vinagreta', 'Lengua a la vinagreta', '45.000', ''],
    ['lechon', 'Lechón', '70.000', 'el kilo'],
    ['pollo-con-papas-fritas', 'Pollo con papas fritas', '25.000', ''],
    ['pernil', 'Pernil', '14.000', 'la porción'],
    ['tabla-de-fiambres', 'Tabla de fiambres', '60.000', 'para 3 personas'],
];

if (PHP_SAPI !== 'cli' || !is_file(EDGE)) {
    exit("Hace falta Microsoft Edge y correrlo desde la consola.\n");
}
$carpeta = __DIR__;
$salida = "$carpeta/comidas";
@mkdir($salida, 0777, true);
$plantilla = file_get_contents("$carpeta/plato.tpl.html");
$solo = $argv[1] ?? null;

foreach ($platos as [$slug, $nombre, $precio, $unidad]) {
    if ($solo && $solo !== $slug) {
        continue;
    }
    $largo = mb_strlen($nombre);
    $tamano = $largo > 20 ? 150 : ($largo > 15 ? 175 : 210);
    // Si hay una foto del plato en deploy/flyers/fotos/<plato>.jpg, el flyer la lleva
    $foto = "$carpeta/fotos/$slug.jpg";
    $conFoto = is_file($foto);
    if ($conFoto) {
        $tamano = (int)($tamano * .66);
    }
    $html = strtr($plantilla, [
        '{{clase}}' => $conFoto ? 'con-foto' : '',
        '{{foto}}' => $conFoto ? '<div class="foto"><img src="file:///' . str_replace('\\', '/', $foto) . '" alt=""></div>' : '',
        '{{sin-cloche}}' => $conFoto ? 'display:none' : '',
        '{{nombre}}' => htmlspecialchars($nombre),
        '{{precio}}' => $precio,
        '{{unidad}}' => $unidad !== '' ? '<small>' . htmlspecialchars($unidad) . '</small>' : '',
        '{{tamano}}' => $tamano,
    ]);
    $temporal = sys_get_temp_dir() . "/flyer-$slug.html";
    file_put_contents($temporal, $html);
    $png = "$salida/$slug.png";
    @unlink($png);
    for ($i = 0; $i < 4 && !is_file($png); $i++) {
        $orden = '"' . EDGE . '" --headless --disable-gpu --hide-scrollbars --force-device-scale-factor=1 --window-size=1600,1200'
            . ' --virtual-time-budget=15000 --screenshot="' . $png . '" "file:///' . str_replace('\\', '/', $temporal) . '" 2>NUL';
        exec($orden);
        is_file($png) || sleep(2);
    }
    unlink($temporal);
    echo (is_file($png) ? 'listo   ' : 'FALLÓ   ') . "$slug\n";
}
