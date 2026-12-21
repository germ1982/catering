<?php

/**
 * Carga en Comidas una tarjeta por plato de Navidad, con su flyer como foto y su precio.
 * Es para la base LOCAL. En el sitio publicado las tarjetas las carga la migración m261221_000006
 * (usa los JPG de migrations/navidad/, copiados de deploy/flyers/comidas/).
 *
 *   C:\xampp\php\php.exe deploy/flyers/cargar_comidas.php
 *
 * Si la tarjeta ya existe, no la repite.
 */

use app\components\Fotos;
use app\models\Item;
use yii\web\UploadedFile;

$raiz = dirname(__DIR__, 2);
require "$raiz/vendor/autoload.php";
require "$raiz/vendor/yiisoft/yii2/Yii.php";
new yii\console\Application(require "$raiz/config/console.php");
Yii::setAlias('@webroot', "$raiz/web");

const GRUPO = 'Navidad y Año Nuevo';

// [archivo, título, precio, unidad, texto extra, destacado]
$platos = [
    ['vitel-tone', 'Vitel toné', 45000, 'el kilo', '', 1],
    ['matambre-arrollado', 'Matambre arrollado', 70000, null, 'Casero y listo para compartir.', 1],
    ['arrollado-de-pollo', 'Arrollado de pollo', 40000, null, 'Hecho casero, sabor tradicional.', 0],
    ['lengua-a-la-vinagreta', 'Lengua a la vinagreta', 45000, null, '', 0],
    ['lechon', 'Lechón', 70000, 'el kilo', 'Especial para compartir.', 1],
    ['pollo-con-papas-fritas', 'Pollo con papas fritas', 25000, null, '', 0],
    ['pernil', 'Pernil', 14000, 'la porción', '', 0],
    ['tabla-de-fiambres', 'Tabla de fiambres', 60000, 'para 3 personas', 'Una tabla para compartir entre 3 personas.', 1],
];

foreach ($platos as $i => [$archivo, $titulo, $precio, $unidad, $extra, $destacado]) {
    if (Item::find()->where(['seccion' => 'comidas', 'grupo' => GRUPO, 'titulo' => $titulo])->exists()) {
        echo "ya estaba  $titulo\n";
        continue;
    }
    $png = "$raiz/deploy/flyers/comidas/$archivo.png";
    $subida = new UploadedFile(['name' => "$archivo.png", 'tempName' => $png, 'type' => 'image/png', 'size' => filesize($png), 'error' => UPLOAD_ERR_OK]);
    $fotos = Fotos::guardar($subida, 'item');
    if (is_string($fotos)) {
        echo "FALLÓ la foto de $titulo: $fotos\n";
        continue;
    }
    $item = new Item([
        'seccion' => 'comidas', 'grupo' => GRUPO, 'titulo' => $titulo, 'precio' => $precio, 'unidad' => $unidad,
        'resumen' => 'Reservá tu comida para Navidad y Año Nuevo.',
        'descripcion' => trim($extra . "\nReservá tu comida para Navidad y Año Nuevo. ¡No te quedes sin tu comida!"),
        'destacado' => $destacado, 'activo' => 1, 'orden' => $i - 20,   // negativo: el grupo sale primero
        'imagen' => $fotos[0], 'miniatura' => $fotos[1],
    ]);
    echo ($item->save(false) ? 'cargado    ' : 'FALLÓ      ') . "$titulo\n";
}
