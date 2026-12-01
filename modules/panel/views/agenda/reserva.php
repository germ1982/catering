<?php

/**
 * @var yii\web\View $this
 * @var app\models\Reserva $reserva
 */

use yii\helpers\Html;

$this->title = 'Editar encargo';
?>
<p><?= Html::a('<i class="bi bi-arrow-left"></i> ' . Html::encode($reserva->evento->titulo), ['ver', 'id' => $reserva->evento_id]) ?></p>
<h1 class="h3 mb-1"><?= $this->title ?></h1>
<p class="opacity-75">Para corregir el nombre o el teléfono de un cliente, editalo en <?= Html::a('Clientes', ['/panel/cliente/index']) ?>.</p>
<?= $this->render('_form_reserva', ['reserva' => $reserva, 'boton' => 'Guardar']) ?>
