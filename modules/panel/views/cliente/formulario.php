<?php

/**
 * @var yii\web\View $this
 * @var app\models\Cliente $modelo
 */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = $modelo->isNewRecord ? 'Nuevo cliente' : 'Editar: ' . $modelo->nombre;
?>
<h1 class="h3 mb-3"><?= Html::encode($this->title) ?></h1>
<?php $form = ActiveForm::begin(); ?>
<div class="row">
    <div class="col-md-6"><?= $form->field($modelo, 'nombre')->textInput(['maxlength' => true]) ?></div>
    <div class="col-md-6"><?= $form->field($modelo, 'telefono')->textInput(['maxlength' => true, 'inputmode' => 'tel']) ?></div>
    <div class="col-md-6"><?= $form->field($modelo, 'email')->input('email') ?></div>
    <div class="col-md-6"><?= $form->field($modelo, 'direccion')->textInput(['maxlength' => true]) ?></div>
</div>
<?= $form->field($modelo, 'notas')->textarea(['rows' => 3]) ?>
<?= Html::submitButton('Guardar', ['class' => 'btn btn-primario']) ?>
<?= Html::a('Cancelar', $modelo->isNewRecord ? ['index'] : ['ver', 'id' => $modelo->id], ['class' => 'btn btn-link']) ?>
<?php ActiveForm::end(); ?>
