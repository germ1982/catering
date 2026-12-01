<?php

/**
 * Calendario del mes.
 *
 * @var yii\web\View $this
 * @var DateTimeImmutable $primero
 * @var DateTimeImmutable $desde
 * @var DateTimeImmutable $hasta
 * @var array<string, app\models\Evento[]> $porDia
 */

use app\models\Evento;
use yii\helpers\Html;

$this->title = 'Agenda';
$mes = $primero->format('Y-m');
$nombreMes = ucfirst(Evento::MESES[(int)$primero->format('n')]) . ' ' . $primero->format('Y');
$hoy = date('Y-m-d');

$delMes = [];
$ocupados = 0;
foreach ($porDia as $fecha => $eventos) {
    if (substr($fecha, 0, 7) !== $mes) {
        continue;
    }
    array_push($delMes, ...$eventos);
    $ocupados += (int)(bool)array_filter($eventos, fn($e) => $e->estado !== 'cancelado');
}
$libres = (int)$primero->format('t') - $ocupados;
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0"><?= $this->title ?></h1>
    <div class="d-flex flex-wrap gap-2">
        <?= Html::a('<i class="bi bi-egg-fried"></i> Plato del día', ['crear', 'tipo' => 'plato'], ['class' => 'btn btn-primario']) ?>
        <?= Html::a('<i class="bi bi-megaphone"></i> Evento público', ['crear', 'tipo' => 'publico'], ['class' => 'btn btn-contorno']) ?>
        <?= Html::a('<i class="bi bi-lock"></i> Evento privado', ['crear', 'tipo' => 'privado'], ['class' => 'btn btn-contorno']) ?>
    </div>
</div>

<div class="agenda-barra">
    <?= Html::a('<i class="bi bi-chevron-left"></i>', ['index', 'mes' => $primero->modify('-1 month')->format('Y-m')], ['class' => 'btn btn-contorno', 'aria-label' => 'Mes anterior']) ?>
    <h2><?= $nombreMes ?></h2>
    <?= Html::a('<i class="bi bi-chevron-right"></i>', ['index', 'mes' => $primero->modify('+1 month')->format('Y-m')], ['class' => 'btn btn-contorno', 'aria-label' => 'Mes siguiente']) ?>
    <?= Html::beginForm(['index'], 'get', ['class' => 'agenda-ir']) ?>
    <input type="month" name="mes" value="<?= $mes ?>" class="form-control" aria-label="Ir al mes" onchange="this.form.submit()">
    <?= Html::endForm() ?>
    <?php if ($mes !== date('Y-m')): ?><?= Html::a('Hoy', ['index'], ['class' => 'btn btn-link']) ?><?php endif; ?>
</div>

<div class="calendario">
    <?php foreach (Evento::DIAS as $dia): ?>
        <div class="calendario-dia-semana"><?= mb_substr($dia, 0, 3) ?></div>
    <?php endforeach; ?>
    <?php for ($d = $desde; $d <= $hasta; $d = $d->modify('+1 day')): ?>
        <?php
        $fecha = $d->format('Y-m-d');
        $eventos = $porDia[$fecha] ?? [];
        $activos = array_filter($eventos, fn($e) => $e->estado !== 'cancelado');
        $clases = ['celda'];
        $d->format('Y-m') !== $mes && $clases[] = 'otro-mes';
        $fecha === $hoy && $clases[] = 'hoy';
        $fecha < $hoy && $clases[] = 'pasada';
        $activos && $clases[] = 'ocupada';
        ?>
        <div class="<?= implode(' ', $clases) ?>">
            <?= Html::a('<span>' . $d->format('j') . '</span>', $eventos ? ['dia', 'fecha' => $fecha] : ['crear', 'fecha' => $fecha], [
                'class' => 'celda-fondo',
                'aria-label' => Evento::fechaLarga($fecha) . ($eventos ? ': ' . count($eventos) . ' eventos' : ': libre, agregar evento'),
            ]) ?>
            <?php foreach (array_slice($eventos, 0, 3) as $e): ?>
                <?= Html::a(($e->hora ? '<b>' . $e->hora . '</b> ' : '') . Html::encode($e->titulo), ['ver', 'id' => $e->id], [
                    'class' => "ficha-evento {$e->tipo} {$e->estado}", 'title' => $e->titulo,
                ]) ?>
            <?php endforeach; ?>
            <?php if (count($eventos) > 3): ?>
                <?= Html::a('+ ' . (count($eventos) - 3) . ' más', ['dia', 'fecha' => $fecha], ['class' => 'mas']) ?>
            <?php endif; ?>
        </div>
    <?php endfor; ?>
</div>

<div class="leyenda">
    <span><i class="ficha-evento plato"></i> Plato del día</span>
    <span><i class="ficha-evento publico"></i> Público</span>
    <span><i class="ficha-evento privado"></i> Privado</span>
    <span><i class="ficha-evento publico tentativo"></i> A confirmar</span>
    <span><i class="ficha-evento publico cancelado"></i> Cancelado</span>
    <span class="ms-auto"><strong><?= $ocupados ?></strong> días con eventos · <strong><?= $libres ?></strong> libres</span>
</div>

<h2 class="h5 mt-4">Eventos de <?= mb_strtolower($nombreMes) ?></h2>
<?php if ($delMes): ?>
    <?= $this->render('_lista', ['eventos' => $delMes]) ?>
<?php else: ?>
    <p class="opacity-75">No hay nada anotado este mes. Tocá un día del calendario para agregar un evento.</p>
<?php endif; ?>
