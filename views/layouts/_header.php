<?php

/**
 * @var yii\web\View $this
 * @var app\models\Ajustes $sitio
 */

use app\components\Fotos;
use app\models\Seccion;
use yii\helpers\Html;
use yii\helpers\Url;

$ruta = Yii::$app->controller->route;
$actual = Yii::$app->request->get('seccion');
$otras = ['galeria' => 'Galería', 'nosotros' => 'Nosotros', 'contacto' => 'Contacto'];
$menu = [];
foreach (Seccion::todas() as $clave => $s) {
    // "Novedades" vive en la portada; "pasos" no tiene página
    if (!$s->visible || in_array($clave, ['pasos', 'proximos'], true)) {
        continue;
    }
    // Sin fotos, la galería no se muestra en el menú (se carga desde el panel)
    if ($clave === 'galeria' && !\app\models\Foto::find()->exists()) {
        continue;
    }
    $tarjetas = Yii::$app->params['secciones'][$clave] ?? null;
    $menu[] = [
        $tarjetas['nombre'] ?? ($otras[$clave] ?? $s->titulo),
        $tarjetas ? ['/site/seccion', 'seccion' => $clave] : ["/site/$clave"],
        $tarjetas ? ($ruta === 'site/seccion' && $actual === $clave) : $ruta === "site/$clave",
    ];
}
?>
<header class="barra-superior sticky-top">
    <nav class="navbar navbar-expand-xl">
        <div class="container">
            <a class="navbar-brand marca" href="<?= Url::home() ?>">
                <?php if ($sitio->logo): ?>
                    <img src="<?= Html::encode(Fotos::url($sitio->logo)) ?>" alt="">
                <?php else: ?>
                    <i class="bi bi-fire"></i>
                <?php endif; ?>
                <span><?= Html::encode($sitio->nombre) ?><?php if ($sitio->eslogan): ?><small><?= Html::encode($sitio->eslogan) ?></small><?php endif; ?></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Menú">
                <i class="bi bi-list"></i>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto align-items-xl-center">
                    <?php foreach ($menu as [$nombre, $url, $activo]): ?>
                        <li class="nav-item"><?= Html::a(Html::encode($nombre), $url, ['class' => 'nav-link' . ($activo ? ' active' : '')]) ?></li>
                    <?php endforeach; ?>
                    <?php if (!Yii::$app->user->isGuest): ?>
                        <li class="nav-item ms-xl-2"><?= Html::a('<i class="bi bi-pencil-square"></i> Panel', ['/panel/item/index'], ['class' => 'btn btn-sm btn-primario']) ?></li>
                        <li class="nav-item"><?= Html::a('<i class="bi bi-calendar3"></i> <span class="d-xl-none">Agenda</span>', ['/panel/agenda/index'], ['class' => 'nav-link', 'title' => 'Agenda', 'aria-label' => 'Agenda']) ?></li>
                        <li class="nav-item">
                            <button type="button" class="btn btn-link nav-link" data-bs-toggle="modal" data-bs-target="#estilos" title="Estilo" aria-label="Estilo"><i class="bi bi-palette"></i> <span class="d-xl-none">Estilo</span></button>
                        </li>
                        <li class="nav-item">
                            <?= Html::beginForm(['/site/salir'], 'post') ?>
                            <?= Html::submitButton('<i class="bi bi-box-arrow-right"></i> <span class="d-xl-none">Salir</span>', ['class' => 'btn btn-link nav-link', 'title' => 'Salir', 'aria-label' => 'Salir']) ?>
                            <?= Html::endForm() ?>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>
