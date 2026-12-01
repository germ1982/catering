<?php

/**
 * @var yii\web\View $this
 * @var app\models\Seccion $bloque
 * @var app\models\Evento[] $eventos
 */

$this->title = $bloque->titulo;
?>
<div class="container contenido">
    <?= $this->render('_titulo', ['bloque' => $bloque, 'etiqueta' => 'h1']) ?>
    <?php if ($eventos): ?>
        <?= $this->render('_eventos', ['eventos' => $eventos]) ?>
    <?php else: ?>
        <p class="text-center">Por ahora no hay fechas anunciadas. ¡Volvé pronto!</p>
    <?php endif; ?>
</div>
