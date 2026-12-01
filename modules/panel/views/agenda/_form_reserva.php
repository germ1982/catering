<?php

/**
 * @var yii\web\View $this
 * @var app\models\Reserva $reserva
 * @var string $boton
 */

use yii\bootstrap5\ActiveForm;
use yii\helpers\Html;

?>
<?php $form = ActiveForm::begin(); ?>
<div class="row">
    <?= $this->render('_cliente', ['form' => $form, 'modelo' => $reserva, 'columna' => 'col-md-6']) ?>
    <div class="col-4 col-md-2"><?= $form->field($reserva, 'cantidad')->input('number', ['min' => 1]) ?></div>
    <div class="col-8 col-md-4"><?= $form->field($reserva, 'importe')->textInput(['inputmode' => 'decimal']) ?></div>
    <div class="col-md-6"><?= $form->field($reserva, 'detalle')->textInput(['maxlength' => true, 'placeholder' => 'Ej. retira a las 13']) ?></div>
</div>
<div class="d-flex flex-wrap align-items-center gap-4">
    <?= $form->field($reserva, 'pagado', ['options' => ['class' => '']])->checkbox() ?>
    <?= $form->field($reserva, 'entregado', ['options' => ['class' => '']])->checkbox() ?>
    <?= Html::submitButton($boton, ['class' => 'btn btn-primario ms-auto']) ?>
</div>
<?php ActiveForm::end(); ?>
