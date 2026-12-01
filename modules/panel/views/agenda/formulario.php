<?php

/**
 * @var yii\web\View $this
 * @var app\models\Evento $modelo
 */

use app\models\Evento;
use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

$this->title = $modelo->isNewRecord ? 'Nuevo evento' : 'Editar: ' . $modelo->titulo;
?>
<h1 class="h3 mb-3"><?= Html::encode($this->title) ?></h1>
<?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data', 'class' => 'form-evento']]); ?>
<?= $form->field($modelo, 'tipo')->radioList([
    'plato' => 'Plato del día: se anuncia en el sitio y recibe encargos',
    'publico' => 'Evento público: locro, asado, feria... se anuncia y recibe encargos',
    'privado' => 'Privado: casamiento, cumpleaños... solo lo ves en el panel',
]) ?>
<?= $form->field($modelo, 'titulo')->textInput(['maxlength' => true, 'placeholder' => 'Ej. Locro del 25 de Mayo']) ?>
<div class="row">
    <div class="col-md-4"><?= $form->field($modelo, 'fecha')->input('date') ?></div>
    <div class="col-md-4"><?= $form->field($modelo, 'hora')->input('time') ?></div>
    <div class="col-md-4"><?= $form->field($modelo, 'estado')->dropDownList(Evento::ESTADOS) ?></div>
</div>
<?= $form->field($modelo, 'descripcion')->textarea(['rows' => 4]) ?>
<?= $form->field($modelo, 'lugar')->textInput(['maxlength' => true]) ?>

<div data-solo="plato publico">
    <div class="row">
        <div class="col-md-4"><?= $form->field($modelo, 'precio')->textInput(['inputmode' => 'decimal']) ?></div>
        <div class="col-md-4"><?= $form->field($modelo, 'unidad')->textInput(['maxlength' => true]) ?></div>
        <div class="col-md-4"><?= $form->field($modelo, 'cupo')->input('number', ['min' => 1]) ?></div>
    </div>
    <?= $this->render('//layouts/_imagen', ['form' => $form, 'modelo' => $modelo, 'atributo' => 'imagenNueva', 'ayuda' => 'La foto con la que se anuncia en la portada.']) ?>
    <?= $form->field($modelo, 'activo')->checkbox() ?>
</div>

<div data-solo="privado">
    <div class="row">
        <?= $this->render('_cliente', ['form' => $form, 'modelo' => $modelo, 'columna' => 'col-md-6']) ?>
        <div class="col-md-4"><?= $form->field($modelo, 'personas')->input('number', ['min' => 1]) ?></div>
        <div class="col-md-4"><?= $form->field($modelo, 'importe')->textInput(['inputmode' => 'decimal']) ?></div>
        <div class="col-md-4"><?= $form->field($modelo, 'sena')->textInput(['inputmode' => 'decimal']) ?></div>
    </div>
</div>

<?= $form->field($modelo, 'notas')->textarea(['rows' => 3]) ?>
<?= Html::submitButton('Guardar', ['class' => 'btn btn-primario']) ?>
<?= Html::a('Cancelar', $modelo->isNewRecord ? ['index'] : ['ver', 'id' => $modelo->id], ['class' => 'btn btn-link']) ?>
<?php ActiveForm::end(); ?>
