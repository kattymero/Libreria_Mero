<?php
use yii\helpers\Html;

$this->title = 'Catálogo de Libros';
?>

<div class="tlibro-catalogo container my-5">
    <h2 class="text-dark mb-4 fw-light">Catálogo Literario</h2>
    <hr class="mb-5">
    
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php foreach ($libros as $libro): ?>
            <div class="col">
                <div class="card h-100 shadow-sm border border-light rounded-3 overflow-hidden">
                    <?php if ($libro->foto_libro): ?>
                        <?= Html::img('data:image/png;base64,' . base64_encode($libro->foto_libro), [
                            'class' => 'card-img-top', 
                            'style' => 'height: 280px; object-fit: cover;'
                        ]) ?>
                    <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 280px;">
                            <span class="text-muted small">Sin Portada</span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card-body">
                        <h5 class="card-title text-truncate fw-semibold"><?= Html::encode($libro->titulo_libro) ?></h5>
                        <p class="card-text small text-muted mt-2" style="height: 60px; overflow: hidden;">
                            <?= Html::encode($libro->resumen_libro) ?>
                        </p>
                        <p class="text-success small fw-bold mt-2">
                            Editorial: <?= Html::encode($libro->teditorialIdteditorial->nombre_editorial ?? 'N/A') ?>
                        </p>
                    </div>
                    
                    <div class="card-footer bg-white border-0 pt-0 pb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fs-5 text-dark fw-bold">$<?= number_format($libro->precio_libro, 2) ?></span>
                            <?= Html::a('Comprar', ['#'], ['class' => 'btn btn-outline-success btn-sm px-3']) ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>