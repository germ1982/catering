<?php

/**
 * Nombre y teléfono del cliente: sugiere los ya cargados y completa el otro dato.
 *
 * @var yii\web\View $this
 * @var yii\bootstrap5\ActiveForm $form
 * @var app\models\Evento|app\models\Reserva $modelo
 * @var string $columna  clase de la columna de cada campo
 */

use app\models\Cliente;
use yii\helpers\Html;

$clientes = Cliente::find()->orderBy('nombre')->all();
?>
<div class="<?= $columna ?>">
    <?= $form->field($modelo, 'cliente_nombre')->textInput(['list' => 'clientes-nombres', 'maxlength' => true, 'autocomplete' => 'off', 'data-cliente' => 'nombre']) ?>
</div>
<div class="<?= $columna ?>">
    <?= $form->field($modelo, 'cliente_telefono')->textInput(['list' => 'clientes-telefonos', 'maxlength' => true, 'autocomplete' => 'off', 'inputmode' => 'tel', 'data-cliente' => 'telefono']) ?>
</div>
<datalist id="clientes-nombres">
    <?php foreach ($clientes as $c): ?>
        <option value="<?= Html::encode($c->nombre) ?>" data-telefono="<?= Html::encode($c->telefono) ?>"><?= Html::encode($c->telefono) ?></option>
    <?php endforeach; ?>
</datalist>
<datalist id="clientes-telefonos">
    <?php foreach ($clientes as $c): ?>
        <?php if ($c->telefono): ?><option value="<?= Html::encode($c->telefono) ?>" data-nombre="<?= Html::encode($c->nombre) ?>"><?= Html::encode($c->nombre) ?></option><?php endif; ?>
    <?php endforeach; ?>
</datalist>
