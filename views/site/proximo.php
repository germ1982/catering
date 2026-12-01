<?php

/**
 * Un evento anunciado.
 *
 * @var yii\web\View $this
 * @var app\models\Evento $evento
 */

use app\components\Fotos;
use app\models\Ajustes;
use app\models\Evento;
use yii\helpers\Html;

$sitio = Ajustes::actual();
$this->title = $evento->titulo;
$this->params['descripcion'] = $evento->cuando;
if ($evento->imagen) {
    $this->params['og'] = ['image' => Fotos::urlAbsoluta($evento->imagen)];
}
$mensaje = '¡Hola! Quiero encargar: ' . $evento->titulo . ' del ' . $evento->cuando . ' (' . $evento->urlCompartir . ')';
?>
<div class="container contenido">
    <p><?= Html::a('<i class="bi bi-arrow-left"></i> Novedades', ['/site/proximos']) ?></p>
    <div class="row g-4">
        <div class="col-md-6">
            <?php if ($evento->imagen): ?>
                <button type="button" class="ficha-foto" data-ampliar="<?= Html::encode(Fotos::url($evento->imagen)) ?>">
                    <img src="<?= Html::encode(Fotos::url($evento->imagen)) ?>" alt="<?= Html::encode($evento->titulo) ?>">
                </button>
            <?php else: ?>
                <div class="ficha-foto"><span class="sin-foto"><i class="bi bi-calendar-heart"></i></span></div>
            <?php endif; ?>
        </div>
        <div class="col-md-6">
            <span class="antetitulo"><?= $evento->tipo === 'plato' ? 'Plato del día · ' : '' ?><?= Html::encode($evento->cuando) ?></span>
            <h1><?= Html::encode($evento->titulo) ?></h1>
            <?php if ($evento->lugar): ?><p><i class="bi bi-geo-alt"></i> <?= Html::encode($evento->lugar) ?></p><?php endif; ?>
            <?php if ($evento->precio !== null): ?>
                <p class="precio precio-grande"><?= Evento::pesos($evento->precio) ?> <small><?= Html::encode($evento->unidad) ?></small></p>
            <?php endif; ?>
            <?php if ($evento->descripcion): ?><div class="texto-bloque"><?= nl2br(Html::encode($evento->descripcion)) ?></div><?php endif; ?>
            <div class="d-flex flex-wrap gap-2 my-3">
                <?php if ($sitio->whatsapp): ?>
                    <?= Html::a('<i class="bi bi-whatsapp"></i> Encargar por WhatsApp', $sitio->whatsappUrl($mensaje), ['class' => 'btn btn-lg btn-primario', 'target' => '_blank', 'rel' => 'noopener']) ?>
                <?php else: ?>
                    <?= Html::a('Contactanos para encargar', ['/site/contacto'], ['class' => 'btn btn-lg btn-primario']) ?>
                <?php endif; ?>
                <?php if (!Yii::$app->user->isGuest): ?>
                    <?= Html::a('<i class="bi bi-pencil"></i> Editar', ['/panel/agenda/editar', 'id' => $evento->id], ['class' => 'btn btn-lg btn-contorno']) ?>
                    <?= Html::a('<i class="bi bi-calendar3"></i> Ver encargos', ['/panel/agenda/ver', 'id' => $evento->id], ['class' => 'btn btn-lg btn-contorno']) ?>
                <?php endif; ?>
            </div>
            <?= $this->render('//layouts/_compartir', ['url' => $evento->urlCompartir, 'titulo' => $evento->titulo]) ?>
        </div>
    </div>
</div>
