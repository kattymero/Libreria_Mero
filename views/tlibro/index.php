<?php

use app\models\Tlibro;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\TlibroSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Libros';
?>
<div class="tlibro-index container my-5 font-sans">

    <div class="mb-2 text-muted small">
        <?= Html::a('Inicio', ['/site/home'], ['class' => 'text-decoration-none text-muted']) ?> 
        <span class="mx-1 text-secondary">›</span> 
        <span class="text-dark fw-semibold">Libros</span>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-normal text-dark m-0" style="font-family: system-ui, -apple-system, sans-serif;"><?= Html::encode($this->title) ?></h1>
        <?= Html::a('Crear Libro', ['create'], [
            'class' => 'btn btn-primary btn-mero-create px-4 py-2 fw-semibold text-white'
        ]) ?>
    </div>

    <div class="card shadow-sm border border-muted bg-white rounded-3 overflow-hidden">
        <?php Pjax::begin(); ?>

        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table align-middle mb-0 custom-mero-grid'],
            'summary' => '<div class="p-3 border-bottom text-secondary bg-light small">Showing <span class="fw-semibold text-dark">{begin}-{end}</span> of {totalCount} items.</div>',
            'pager' => [
                'options' => ['class' => 'pagination justify-content-end p-3 m-0 gap-1'],
                'linkContainerOptions' => ['class' => 'page-item'],
                'linkOptions' => ['class' => 'page-link rounded border-0 text-dark fw-semibold px-3 py-1'],
            ],
            'columns' => [
                [
                    'class' => 'yii\grid\SerialColumn',
                    'header' => '#',
                    'headerOptions' => ['class' => 'text-secondary font-sans text-uppercase small py-3 px-3', 'style' => 'width: 60px; font-weight: 600;'],
                    'contentOptions' => ['class' => 'text-secondary small px-3']
                ],
                // =============================================================
                // NUEVA COLUMNA: Renderizado dinámico de la Imagen de Portada
                // =============================================================
// Columna modificada para leer LONGBLOB directo de base de datos
                [
                    'label' => 'Portada',
                    'format' => 'raw',
                    'headerOptions' => ['class' => 'text-secondary font-sans text-uppercase small py-3', 'style' => 'width: 90px; font-weight: 600;'],
                    'value' => function ($model) {
                        if ($model->foto_libro) {
                            // Convertir los bits binarios a base64 para que el navegador los entienda como imagen
                            $base64 = base64_encode($model->foto_libro);
                            return Html::img('data:image/png;base64,' . $base64, [
                                'class' => 'rounded shadow-sm border',
                                'style' => 'width: 50px; height: 65px; object-fit: cover;'
                            ]);
                        } else {
                            // Miniatura gris por defecto si no tiene datos cargados
                            return '<div class="bg-light rounded text-center border text-muted d-flex align-items-center justify-content-center" style="width: 50px; height: 65px; font-size: 11px; font-weight: 500;">No Img</div>';
                        }
                    }
                ],
                // =============================================================
                [
                    'attribute' => 'ISBN',
                    'headerOptions' => ['class' => 'text-secondary font-sans text-uppercase small py-3', 'style' => 'font-weight: 600;'],
                    'contentOptions' => ['class' => 'fw-semibold', 'style' => 'color: #0f4c3a;']
                ],
                [
                    'attribute' => 'titulo_libro',
                    'headerOptions' => ['class' => 'text-secondary font-sans text-uppercase small py-3', 'style' => 'font-weight: 600;'],
                    'contentOptions' => ['class' => 'text-dark fw-semibold']
                ],
                [
                    'attribute' => 'pagina_libro',
                    'headerOptions' => ['class' => 'text-secondary font-sans text-uppercase small py-3', 'style' => 'font-weight: 600;'],
                    'contentOptions' => ['class' => 'text-dark']
                ],
                [
                    'attribute' => 'fpublicacion_libro',
                    'headerOptions' => ['class' => 'text-secondary font-sans text-uppercase small py-3', 'style' => 'font-weight: 600;'],
                    'contentOptions' => ['class' => 'text-dark']
                ],
                [
                    'attribute' => 'resumen_libro',
                    'format' => 'ntext',
                    'headerOptions' => ['class' => 'text-secondary font-sans text-uppercase small py-3', 'style' => 'font-weight: 600;'],
                    'contentOptions' => ['class' => 'text-muted small', 'style' => 'max-width: 240px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;']
                ],
                [
                    'class' => ActionColumn::className(),
                    'header' => 'ACTIONS',
                    'headerOptions' => ['class' => 'text-secondary font-sans text-uppercase small py-3 text-center', 'style' => 'width: 140px; font-weight: 600;'],
                    'contentOptions' => ['class' => 'text-center cell-actions'],
                    'urlCreator' => function ($action, Tlibro $model, $key, $index, $column) {
                        return Url::toRoute([$action, 'ISBN' => $model->ISBN]);
                    },
                    'buttons' => [
                        'view' => function ($url, $model) {
                            return Html::a('👁', $url, [
                                'class' => 'mx-2 text-decoration-none text-success fs-5 action-ico',
                                'title' => 'Ver'
                            ]);
                        },
                        'update' => function ($url, $model) {
                            return Html::a('✏️', $url, [
                                'class' => 'mx-2 text-decoration-none text-warning fs-5 action-ico',
                                'title' => 'Editar'
                            ]);
                        },
                        'delete' => function ($url, $model) {
                            return Html::a('🗑', $url, [
                                'class' => 'mx-2 text-decoration-none text-danger fs-5 action-ico',
                                'title' => 'Eliminar',
                                'data-confirm' => '¿Estás seguro de que deseas eliminar este libro?',
                                'data-method' => 'post',
                            ]);
                        },
                    ]
                ],
            ],
        ]); ?>

        <?php Pjax::end(); ?>
    </div>
</div>