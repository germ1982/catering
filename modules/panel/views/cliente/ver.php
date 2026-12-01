<?php

/**
 * @var yii\web\View $this
 * @var app\models\Cliente $cliente
 */

use app\models\Evento;
use yii\helpers\Html;

$this->title = $cliente->nombre;
$reservas = $cliente->getReservas()->with('evento')->orderBy(['id' => SORT_DESC])->all();
$eventos = $cliente->getEventos()->orderBy(['fecha' => SORT_DESC])->all();
$externo = ['target' => '_blank', 'rel' => 'noopener'];
?>
<p><?= Html::a('<i class="bi bi-arrow-left"></i> Clientes', ['index']) ?></p>
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <h1 class="h3 mb-0"><?= Html::encode($cliente->nombre) ?></h1>
    <div class="d-flex flex-wrap gap-2">
        <?php if ($cliente->whatsappUrl): ?><?= Html::a('<i class="bi bi-whatsapp"></i> Escribirle', $cliente->whatsappUrl, ['class' => 'btn btn-contorno'] + $externo) ?><?php endif; ?>
        <?= Html::a('<i class="bi bi-pencil"></i> Editar', ['editar', 'id' => $cliente->id], ['class' => 'btn btn-contorno']) ?>
        <?php if (!$reservas && !$eventos): ?>
            <?= Html::a('<i class="bi bi-trash"></i>', ['borrar', 'id' => $cliente->id], [
                'class' => 'btn btn-outline-danger', 'data-method' => 'post', 'aria-label' => 'Borrar', 'data-confirm' => '¿Borrar a ' . $cliente->nombre . '?',
            ]) ?>
        <?php endif; ?>
    </div>
</div>
<ul class="lista-contacto mb-4">
    <?php foreach (['telefono' => 'bi-telephone', 'email' => 'bi-envelope', 'direccion' => 'bi-geo-alt', 'notas' => 'bi-sticky'] as $campo => $icono): ?>
        <?php if ($cliente->$campo): ?><li><i class="bi <?= $icono ?>"></i> <span><?= nl2br(Html::encode($cliente->$campo)) ?></span></li><?php endif; ?>
    <?php endforeach; ?>
</ul>

<?php if ($reservas): ?>
    <h2 class="h5">Encargos</h2>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Evento</th><th class="text-center">Cant.</th><th class="text-end">Importe</th><th class="text-center">Pagó</th><th class="text-center">Entregado</th></tr></thead>
            <tbody>
            <?php foreach ($reservas as $r): ?>
                <tr>
                    <td><?= Html::a(Html::encode($r->evento->titulo), ['/panel/agenda/ver', 'id' => $r->evento_id]) ?>
                        <small class="d-block opacity-75"><?= Yii::$app->formatter->asDate($r->evento->fecha) ?></small></td>
                    <td class="text-center"><?= $r->cantidad ?></td>
                    <td class="text-end text-nowrap"><?= $r->importe === null ? '—' : Evento::pesos($r->importe) ?></td>
                    <td class="text-center"><?= $r->pagado ? 'Sí' : '<strong>No</strong>' ?></td>
                    <td class="text-center"><?= $r->entregado ? 'Sí' : 'No' ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php if ($eventos): ?>
    <h2 class="h5">Eventos contratados</h2>
    <?= $this->render('@app/modules/panel/views/agenda/_lista', ['eventos' => $eventos]) ?>
<?php endif; ?>
<?php if (!$reservas && !$eventos): ?><p class="opacity-75">Todavía no tiene encargos ni eventos.</p><?php endif; ?>
