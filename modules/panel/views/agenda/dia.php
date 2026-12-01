<?php

/**
 * @var yii\web\View $this
 * @var string $fecha
 * @var app\models\Evento[] $eventos
 */

use app\models\Evento;
use yii\helpers\Html;

$this->title = Evento::fechaLarga($fecha);
?>
<p><?= Html::a('<i class="bi bi-arrow-left"></i> Calendario', ['index', 'mes' => substr($fecha, 0, 7)]) ?></p>
<h1 class="h3 mb-3"><?= Html::encode($this->title) ?></h1>
<?php if ($eventos): ?>
    <?= $this->render('_lista', ['eventos' => $eventos]) ?>
<?php else: ?>
    <p class="opacity-75">Día libre.</p>
<?php endif; ?>
<div class="d-flex flex-wrap gap-2 mt-3">
    <?= Html::a('<i class="bi bi-egg-fried"></i> Plato del día', ['crear', 'fecha' => $fecha, 'tipo' => 'plato'], ['class' => 'btn btn-primario']) ?>
    <?= Html::a('<i class="bi bi-megaphone"></i> Agregar público', ['crear', 'fecha' => $fecha, 'tipo' => 'publico'], ['class' => 'btn btn-contorno']) ?>
    <?= Html::a('<i class="bi bi-lock"></i> Agregar privado', ['crear', 'fecha' => $fecha, 'tipo' => 'privado'], ['class' => 'btn btn-contorno']) ?>
</div>
