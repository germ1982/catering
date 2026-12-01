<?php

/**
 * Ficha de un evento.
 *
 * @var yii\web\View $this
 * @var app\models\Evento $evento
 * @var app\models\Reserva $nueva
 */

use app\models\Evento;
use yii\helpers\Html;

$this->title = $evento->titulo;
$publico = $evento->tipo !== 'privado';
$reservas = $publico ? $evento->getReservas()->with('cliente')->all() : [];
$pedidas = $cobrado = $porCobrar = $sinEntregar = 0;
foreach ($reservas as $r) {
    $pedidas += $r->cantidad;
    $r->pagado ? $cobrado += $r->importe : $porCobrar += $r->importe;
    $r->entregado || $sinEntregar += $r->cantidad;
}
$otros = $evento->otrosDelDia();
$externo = ['target' => '_blank', 'rel' => 'noopener'];
?>
<p><?= Html::a('<i class="bi bi-arrow-left"></i> Calendario', ['index', 'mes' => substr($evento->fecha, 0, 7)]) ?></p>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <span class="etiqueta <?= $evento->tipo ?>"><?= Evento::TIPOS[$evento->tipo] ?></span>
        <span class="etiqueta <?= $evento->estado ?>"><?= Evento::ESTADOS[$evento->estado] ?></span>
        <h1 class="h3 mt-2 mb-1"><?= Html::encode($evento->titulo) ?></h1>
        <div class="opacity-75"><i class="bi bi-calendar3"></i> <?= Html::encode($evento->cuando) ?>
            <?php if ($evento->lugar): ?> · <i class="bi bi-geo-alt"></i> <?= Html::encode($evento->lugar) ?><?php endif; ?></div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php if ($evento->anunciado): ?>
            <?= Html::a('<i class="bi bi-whatsapp"></i> Compartir', 'https://wa.me/?text=' . rawurlencode($evento->titulo . ' · ' . $evento->cuando . "\n" . $evento->urlCompartir), ['class' => 'btn btn-contorno'] + $externo) ?>
        <?php endif; ?>
        <?= Html::a('<i class="bi bi-pencil"></i> Editar', ['editar', 'id' => $evento->id], ['class' => 'btn btn-contorno']) ?>
        <?= Html::a('<i class="bi bi-trash"></i>', ['borrar', 'id' => $evento->id], [
            'class' => 'btn btn-outline-danger', 'data-method' => 'post', 'aria-label' => 'Borrar',
            'data-confirm' => '¿Borrar «' . $evento->titulo . '»?' . ($evento->reservas ? ' Se borran también sus ' . count($evento->reservas) . ' encargos.' : ''),
        ]) ?>
    </div>
</div>

<?php if ($otros): ?>
    <div class="alert alert-warning"><i class="bi bi-exclamation-triangle"></i> Ese día también tenés:
        <?= implode(', ', array_map(fn($o) => Html::a(Html::encode($o->titulo), ['ver', 'id' => $o->id], ['class' => 'alert-link']), $otros)) ?>.</div>
<?php endif; ?>
<?php if ($evento->descripcion): ?><p><?= nl2br(Html::encode($evento->descripcion)) ?></p><?php endif; ?>
<?php if ($evento->notas): ?><div class="caja mb-3"><strong><i class="bi bi-sticky"></i> Notas internas</strong><br><?= nl2br(Html::encode($evento->notas)) ?></div><?php endif; ?>

<?php if (!$publico): ?>
    <div class="resumen">
        <?php if ($evento->personas): ?><div><small>Personas</small><b><?= $evento->personas ?></b></div><?php endif; ?>
        <?php if ($evento->importe !== null): ?>
            <div><small>Importe</small><b><?= Evento::pesos($evento->importe) ?></b></div>
            <div><small>Pagado</small><b><?= Evento::pesos($evento->sena) ?></b></div>
            <div><small>Saldo</small><b><?= Evento::pesos($evento->importe - $evento->sena) ?></b></div>
        <?php endif; ?>
    </div>
    <?php if ($c = $evento->cliente): ?>
        <div class="caja d-flex flex-wrap align-items-center justify-content-between gap-2">
            <span><i class="bi bi-person"></i> <?= Html::a(Html::encode($c->nombre), ['/panel/cliente/ver', 'id' => $c->id]) ?>
                <?= $c->telefono ? ' · ' . Html::encode($c->telefono) : '' ?></span>
            <?php if ($c->whatsappUrl): ?><?= Html::a('<i class="bi bi-whatsapp"></i> Escribirle', $c->whatsappUrl, ['class' => 'btn btn-sm btn-contorno'] + $externo) ?><?php endif; ?>
        </div>
    <?php endif; ?>
<?php else: ?>
    <?php if (!$evento->anunciado): ?>
        <p class="opacity-75"><i class="bi bi-eye-slash"></i> No se está anunciando en el sitio
            (<?= $evento->fecha < date('Y-m-d') ? 'la fecha ya pasó' : ($evento->estado === 'cancelado' ? 'está cancelado' : 'no tiene marcado "Anunciar en el sitio"') ?>).</p>
    <?php endif; ?>
    <div class="resumen">
        <div><small>Encargado</small><b><?= $pedidas ?><?= $evento->cupo ? ' / ' . $evento->cupo : '' ?></b></div>
        <div><small>Sin entregar</small><b><?= $sinEntregar ?></b></div>
        <div><small>Cobrado</small><b><?= Evento::pesos($cobrado) ?></b></div>
        <div><small>Por cobrar</small><b><?= Evento::pesos($porCobrar) ?></b></div>
    </div>

    <h2 class="h5">Encargos</h2>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Quién</th><th class="text-center">Cant.</th><th class="text-end">Importe</th><th class="text-center">Pagó</th><th class="text-center">Entregado</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($reservas as $r): ?>
                <tr>
                    <td><?= Html::a(Html::encode($r->cliente->nombre), ['/panel/cliente/ver', 'id' => $r->cliente_id]) ?>
                        <small class="d-block opacity-75">
                            <?php if ($r->cliente->whatsappUrl): ?><?= Html::a('<i class="bi bi-whatsapp"></i> ' . Html::encode($r->cliente->telefono), $r->cliente->whatsappUrl, $externo) ?><?php endif; ?>
                            <?= Html::encode($r->detalle) ?>
                        </small></td>
                    <td class="text-center"><?= $r->cantidad ?></td>
                    <td class="text-end text-nowrap"><?= $r->importe === null ? '—' : Evento::pesos($r->importe) ?></td>
                    <?php foreach (['pagado', 'entregado'] as $campo): ?>
                        <td class="text-center">
                            <?= Html::a($r->$campo ? '<i class="bi bi-check-lg"></i> Sí' : 'No', ['marcar', 'id' => $r->id, 'campo' => $campo], [
                                'class' => 'marca-si-no' . ($r->$campo ? ' si' : ''), 'data-method' => 'post', 'title' => 'Tocá para cambiar',
                            ]) ?>
                        </td>
                    <?php endforeach; ?>
                    <td class="text-end text-nowrap">
                        <?= Html::a('<i class="bi bi-pencil"></i>', ['editar-reserva', 'id' => $r->id], ['class' => 'btn btn-sm btn-contorno', 'aria-label' => 'Editar']) ?>
                        <?= Html::a('<i class="bi bi-trash"></i>', ['borrar-reserva', 'id' => $r->id], [
                            'class' => 'btn btn-sm btn-outline-danger', 'data-method' => 'post', 'aria-label' => 'Borrar',
                            'data-confirm' => '¿Borrar el encargo de ' . $r->cliente->nombre . '?',
                        ]) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$reservas): ?><tr><td colspan="6" class="text-center py-4">Todavía no hay encargos.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="caja">
        <h2 class="h5">Anotar un encargo</h2>
        <?= $this->render('_form_reserva', ['reserva' => $nueva, 'boton' => 'Anotar']) ?>
    </div>
<?php endif; ?>
