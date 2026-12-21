<?php

/**
 * Recorta la foto de cada plato de las capturas de los flyers originales y la deja lista
 * (1152×720, algo más suave y nítida) en deploy/flyers/fotos/<plato>.jpg.
 *
 *   C:\xampp\php\php.exe deploy/flyers/recortar_fotos.php "C:\ruta\a\las\capturas"
 *
 * Las capturas son chicas (unos 350 px de ancho), así que las fotos salen algo blandas.
 * Con las imágenes originales, de mayor tamaño, la calidad sube mucho: se copian a
 * deploy/flyers/fotos/<plato>.jpg y se regeneran los flyers.
 */

$carpeta = rtrim($argv[1] ?? '', '\\/');
if ($carpeta === '' || !is_dir($carpeta)) {
    exit("Indicá la carpeta con las capturas (1.png, 2.png...).\n");
}

// plato => [captura, x1, y1, x2, y2]  (en píxeles de la captura; proporción 8:5)
$recortes = [
    'matambre-arrollado' => ['2.png', 38, 165, 348, 359],
    'lengua-a-la-vinagreta' => ['3.png', 10, 197, 335, 400],
    'lechon' => ['4.png', 10, 124, 335, 327],
    'pollo-con-papas-fritas' => ['5.png', 10, 175, 350, 387],
    'arrollado-de-pollo' => ['6.png', 10, 270, 340, 476],
    'vitel-tone' => ['1.png', 103, 326, 283, 438],
    'tabla-de-fiambres' => ['1.png', 188, 305, 349, 406],
    'pernil' => ['1.png', 12, 222, 190, 333],
];

$salida = __DIR__ . '/fotos';
@mkdir($salida, 0777, true);
foreach ($recortes as $plato => [$archivo, $x1, $y1, $x2, $y2]) {
    $origen = imagecreatefromstring(file_get_contents("$carpeta/$archivo"));
    $ancho = $x2 - $x1;
    $alto = $y2 - $y1;
    $foto = imagecreatetruecolor(1152, 720);
    imagecopyresampled($foto, $origen, 0, 0, $x1, $y1, 1152, 720, $ancho, $alto);
    // Un toque de nitidez para compensar el agrandado
    imageconvolution($foto, [[0, -1, 0], [-1, 5.2, -1], [0, -1, 0]], 1, 0);
    imagejpeg($foto, "$salida/$plato.jpg", 92);
    echo sprintf("%-26s %dx%d px de origen\n", $plato, $ancho, $alto);
}
