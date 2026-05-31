<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var app\models\Tlibro $model */

$this->title = 'Libro: ' . $model->titulo_libro;
\yii\web\YiiAsset::register($this);
?>
<div class="tlibro-view container my-5 font-sans">

    <div class="mb-2 text-muted small">
        <?= Html::a('Inicio', ['/site/home'], ['class' => 'text-decoration-none text-muted']) ?> 
        <span class="mx-1 text-secondary">›</span> 
        <?= Html::a('Libros', ['index'], ['class' => 'text-decoration-none text-muted']) ?> 
        <span class="mx-1 text-secondary">›</span> 
        <span class="text-dark fw-semibold">Detalles</span>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-normal text-dark m-0"><?= Html::encode($this->title) ?></h1>
        <div class="d-flex gap-2">
            <?= Html::a('Volver', ['index'], ['class' => 'btn btn-light border text-secondary px-3 fw-semibold']) ?>
            <?= Html::a('Editar', ['update', 'ISBN' => $model->ISBN], ['class' => 'btn btn-outline-warning px-3 fw-semibold']) ?>
            <?= Html::a('Eliminar', ['delete', 'ISBN' => $model->ISBN], [
                'class' => 'btn btn-outline-danger px-3 fw-semibold',
                'data' => [
                    'confirm' => '¿Seguro que deseas eliminar este libro?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </div>

    <div class="card shadow-sm border border-muted bg-white rounded-3 overflow-hidden p-4">
        <div class="row">
<div class="col-md-3 text-center mb-4 mb-md-0 border-end d-flex align-items-center justify-content-center">
                <?php if ($model->foto_libro): ?>
                    <?php $base64 = base64_encode($model->foto_libro); ?>
                    <?= Html::img('data:image/png;base64,' . $base64, [
                        'class' => 'img-fluid rounded shadow border',
                        'style' => 'max-height: 320px; object-fit: cover;'
                    ]) ?>
                <?php else: ?>
                    <div class="bg-light rounded text-center border text-muted d-flex flex-column align-items-center justify-content-center p-5" style="width: 100%; max-width: 220px; height: 300px;">
                        <span class="fs-1 mb-2">📚</span>
                        <div class="small fw-semibold text-uppercase tracking-wider text-secondary">Sin Portada</div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-md-9 d-flex align-items-center">
                <div class="w-100">
                    <?= DetailView::widget([
                        'model' => $model,
                        'options' => ['class' => 'table table-bordered custom-view-table m-0'],
                        'attributes' => [
                            [
                                'attribute' => 'ISBN',
                                'captionOptions' => ['class' => 'text-secondary font-sans text-uppercase small fw-semibold', 'style' => 'width: 25%; background-color: #f8fafc;'],
                                'valueOptions' => ['class' => 'fw-bold', 'style' => 'color: #0f4c3a;']
                            ],
                            [
                                'attribute' => 'titulo_libro',
                                'captionOptions' => ['class' => 'text-secondary font-sans text-uppercase small fw-semibold', 'style' => 'background-color: #f8fafc;'],
                            ],
                            [
                                'attribute' => 'pagina_libro',
                                'captionOptions' => ['class' => 'text-secondary font-sans text-uppercase small fw-semibold', 'style' => 'background-color: #f8fafc;'],
                            ],
[
                                'attribute' => 'fpublicacion_libro',
                                'value' => function($model) {
                                    return $model->fpublicacion_libro ? date('d/m/Y g:i A', strtotime($model->fpublicacion_libro)) : 'No registrada';
                                },
                                'captionOptions' => ['class' => 'text-secondary font-sans text-uppercase small fw-semibold', 'style' => 'background-color: #f8fafc;'],
                            ],
                            [
                                'attribute' => 'resumen_libro',
                                'format' => 'ntext',
                                'captionOptions' => ['class' => 'text-secondary font-sans text-uppercase small fw-semibold', 'style' => 'background-color: #f8fafc;'],
                            ],
                            [
                                'attribute' => 'formato_libro',
                                'captionOptions' => ['class' => 'text-secondary font-sans text-uppercase small fw-semibold', 'style' => 'background-color: #f8fafc;'],
                            ],
                            [
                                'attribute' => 'precio_libro',
                                'value' => function($model) {
                                    return '$' . number_format($model->precio_libro, 2);
                                },
                                'captionOptions' => ['class' => 'text-secondary font-sans text-uppercase small fw-semibold', 'style' => 'background-color: #f8fafc;'],
                            ],
                            [
                                'attribute' => 't_editorial_idt_editorial',
                                'value' => function($model) {
                                    return $model->teditorialIdteditorial->nombre_editorial ?? $model->t_editorial_idt_editorial;
                                },
                                'captionOptions' => ['class' => 'text-secondary font-sans text-uppercase small fw-semibold', 'style' => 'background-color: #f8fafc;'],
                            ],
                        ],
                    ]) ?>
                </div>
            </div>
        </div>
    </div>
</div>