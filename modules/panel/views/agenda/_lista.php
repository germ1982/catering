<?php

/**
 * @var yii\web\View $this
 * @var app\models\Evento[] $eventos
 */

use app\models\Evento;
use yii\helpers\Html;

?>
<ul class="lista-eventos">
    <?php foreach ($eventos as $e): ?>
        <li>
            <?= Html::a(
                '<span class="fecha-cuadro ' . $e->tipo . '"><b>' . (int)substr($e->fecha, 8) . '</b>' . mb_substr(Evento::MESES[(int)substr($e->fecha, 5, 2)], 0, 3) . '</span>'
                . '<span class="datos"><strong>' . Html::encode($e->titulo) . '</strong><small>'
                . Html::encode(implode(' · ', array_filter([
                    Evento::TIPOS[$e->tipo],
                    $e->estado === 'confirmado' ? null : Evento::ESTADOS[$e->estado],
                    $e->hora,
                    $e->tipo === 'privado' ? ($e->cliente->nombre ?? null) : null,
                    $e->tipo !== 'privado' && $e->reservas ? array_sum(array_column($e->reservas, 'cantidad')) . ' encargados' : null,
                    $e->lugar,
                ]))) . '</small></span><i class="bi bi-chevron-right"></i>',
                ['ver', 'id' => $e->id], ['class' => $e->estado]
            ) ?>
        </li>
    <?php endforeach; ?>
</ul>
