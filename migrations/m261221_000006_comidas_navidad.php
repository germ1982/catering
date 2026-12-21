<?php

use app\components\Fotos;
use yii\db\Migration;
use yii\web\UploadedFile;

/**
 * Carga en Comidas las tarjetas de Navidad y Año Nuevo, cada una con su flyer como foto.
 * Los flyers están en migrations/navidad/ (se generan con deploy/flyers/generar.php).
 * Si una tarjeta ya existe (por ejemplo, en la PC donde se armaron), no se repite.
 */
class m261221_000006_comidas_navidad extends Migration
{
    private const GRUPO = 'Navidad y Año Nuevo';

    public function safeUp()
    {
        if (!Yii::getAlias('@webroot', false)) {   // desde la consola no está definido
            Yii::setAlias('@webroot', dirname(__DIR__) . '/web');
        }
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
            $existe = (new \yii\db\Query())->from('{{%item}}')
                ->where(['seccion' => 'comidas', 'grupo' => self::GRUPO, 'titulo' => $titulo])->exists($this->db);
            if ($existe) {
                continue;
            }
            $ruta = __DIR__ . "/navidad/$archivo.jpg";
            $subida = new UploadedFile(['name' => "$archivo.jpg", 'tempName' => $ruta, 'type' => 'image/jpeg', 'size' => filesize($ruta), 'error' => UPLOAD_ERR_OK]);
            $fotos = Fotos::guardar($subida, 'item');
            $this->insert('{{%item}}', [
                'seccion' => 'comidas', 'grupo' => self::GRUPO, 'titulo' => $titulo, 'precio' => $precio, 'unidad' => $unidad,
                'resumen' => 'Reservá tu comida para Navidad y Año Nuevo.',
                'descripcion' => trim($extra . "\nReservá tu comida para Navidad y Año Nuevo. ¡No te quedes sin tu comida!"),
                'destacado' => $destacado, 'activo' => 1, 'orden' => $i - 20,   // negativo: el grupo sale primero
                'imagen' => is_array($fotos) ? $fotos[0] : null, 'miniatura' => is_array($fotos) ? $fotos[1] : null,
            ]);
        }
    }

    public function safeDown()
    {
        $this->delete('{{%item}}', ['seccion' => 'comidas', 'grupo' => self::GRUPO]);
    }
}
