<?php

use app\components\Fotos;
use yii\db\Migration;
use yii\db\Query;
use yii\web\UploadedFile;

/**
 * Pone la foto a las tarjetas de Eventos (Cumpleaños de 15, Casamientos y Eventos de empresa)
 * que todavía no tienen una. Las fotos están en migrations/eventos/.
 * Si la tarjeta ya tiene foto (porque se cargó desde el panel), no se toca.
 */
class m261223_000007_fotos_eventos extends Migration
{
    public function safeUp()
    {
        if (!Yii::getAlias('@webroot', false)) {   // desde la consola no está definido
            Yii::setAlias('@webroot', dirname(__DIR__) . '/web');
        }
        $fotos = [
            'Cumpleaños de 15' => 'quince',
            'Casamientos' => 'casamiento',
            'Eventos de empresa' => 'empresa',
        ];
        foreach ($fotos as $titulo => $archivo) {
            $ids = (new Query())->select('id')->from('{{%item}}')
                ->where(['seccion' => 'eventos', 'titulo' => $titulo])
                ->andWhere(['or', ['imagen' => null], ['imagen' => '']])->column($this->db);
            if (!$ids) {
                continue;
            }
            $ruta = __DIR__ . "/eventos/{$archivo}_2.jpg";
            $subida = new UploadedFile(['name' => "{$archivo}_2.jpg",'tempName' => $ruta, 'type' => 'image/jpeg', 'size' => filesize($ruta), 'error' => UPLOAD_ERR_OK]);
            $guardadas = Fotos::guardar($subida, 'item');
            if (!is_array($guardadas)) {
                continue;
            }
            $this->update('{{%item}}', ['imagen' => $guardadas[0], 'miniatura' => $guardadas[1]], ['id' => $ids[0]]);
        }
    }

    public function safeDown()
    {
        // Las fotos quedan: sacarlas podría borrar una que se cargó a mano
    }
}
