<?php

/**
 * @var yii\web\View $this
 * @var app\models\Cliente[] $clientes
 * @var string $q
 */

use app\models\Evento;
use yii\helpers\Html;

$this->title = 'Clientes';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0"><?= $this->title ?></h1>
    <?= Html::a('<i class="bi bi-person-plus"></i> Agregar', ['crear'], ['class' => 'btn btn-primario']) ?>
</div>
<?= Html::beginForm(['index'], 'get', ['class' => 'd-flex gap-2 mb-3']) ?>
<input type="search" name="q" value="<?= Html::encode($q) ?>" class="form-control" placeholder="Buscar por nombre o teléfono" aria-label="Buscar">
<?= Html::submitButton('<i class="bi bi-search"></i>', ['class' => 'btn btn-contorno', 'aria-label' => 'Buscar']) ?>
<?= Html::endForm() ?>
<div class="table-responsive">
    <table class="table align-middle">
        <thead><tr><th>Nombre</th><th>Teléfono</th><th class="text-center">Encargos</th><th class="text-center">Eventos</th><th class="text-end">Debe</th></tr></thead>
        <tbody>
        <?php foreach ($clientes as $c): ?>
            <?php $debe = array_sum(array_map(fn($r) => $r->pagado ? 0 : (float)$r->importe, $c->reservas)); ?>
            <tr>
                <td><?= Html::a(Html::encode($c->nombre), ['ver', 'id' => $c->id]) ?></td>
                <td class="text-nowrap"><?= $c->whatsappUrl
                    ? Html::a('<i class="bi bi-whatsapp"></i> ' . Html::encode($c->telefono), $c->whatsappUrl, ['target' => '_blank', 'rel' => 'noopener'])
                    : Html::encode($c->telefono ?: '—') ?></td>
                <td class="text-center"><?= count($c->reservas) ?></td>
                <td class="text-center"><?= count($c->eventos) ?></td>
                <td class="text-end text-nowrap"><?= $debe ? Evento::pesos($debe) : '—' ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$clientes): ?><tr><td colspan="5" class="text-center py-4"><?= $q === '' ? 'Todavía no hay clientes. Se van cargando solos al anotar encargos y eventos.' : 'No se encontró nadie.' ?></td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
