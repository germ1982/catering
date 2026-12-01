<?php

/**
 * Tarjetas de los próximos eventos.
 *
 * @var yii\web\View $this
 * @var app\models\Evento[] $eventos
 */

use app\components\Fotos;
use app\models\Evento;
use yii\helpers\Html;
use yii\helpers\StringHelper;

?>
<div class="eventos-grilla">
    <?php foreach ($eventos as $e): ?>
        <div class="evento-tarjeta caja">
        <a class="evento-enlace" href="<?= Html::encode($e->url) ?>">
            <span class="evento-foto">
                <?php if ($e->miniatura): ?>
                    <img src="<?= Html::encode(Fotos::url($e->imagen)) ?>" alt="" loading="lazy">
                <?php else: ?>
                    <span class="sin-foto"><i class="bi bi-calendar-heart"></i></span>
                <?php endif; ?>
                <span class="evento-fecha"><b><?= (int)substr($e->fecha, 8) ?></b><?= mb_substr(Evento::MESES[(int)substr($e->fecha, 5, 2)], 0, 3) ?></span>
            </span>
            <span class="evento-datos">
                <?php if ($e->tipo === 'plato'): ?><em class="evento-tipo">Plato del día</em><?php endif; ?>
                <strong><?= Html::encode($e->titulo) ?></strong>
                <small><?= Html::encode($e->cuando) ?></small>
                <?php if ($e->descripcion): ?><span><?= Html::encode(StringHelper::truncate($e->descripcion, 110)) ?></span><?php endif; ?>
                <?php if ($e->precio !== null): ?><em class="precio"><?= Evento::pesos($e->precio) ?> <small><?= Html::encode($e->unidad) ?></small></em><?php endif; ?>
            </span>
        </a>
        <?php if (!Yii::$app->user->isGuest): ?>
            <?= Html::a('<i class="bi bi-pencil"></i> Editar', ['/panel/agenda/editar', 'id' => $e->id], ['class' => 'btn btn-sm btn-primario evento-editar']) ?>
        <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>
