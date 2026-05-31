<?php
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Usuarios';
?>
<div class="user-index container my-5 font-sans">
    <div class="mb-2 text-muted small">
        <?= Html::a('Inicio', ['/site/home'], ['class' => 'text-decoration-none text-muted']) ?> 
        <span class="mx-1 text-secondary">›</span> 
        <span class="text-dark fw-semibold">Usuarios</span>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-normal text-dark m-0"><?= Html::encode($this->title) ?></h1>
        <?= Html::a('Crear Usuario', ['create'], ['class' => 'btn btn-primary btn-mero-create px-4 py-2 fw-semibold text-white']) ?>
    </div>
        <div class="card shadow-sm border border-muted bg-white rounded-3 overflow-hidden">
        <?php Pjax::begin(); ?>
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'tableOptions' => ['class' => 'table align-middle mb-0 custom-mero-grid'],
            'summary' => '<div class="p-3 border-bottom text-secondary bg-light small">Mostrando {begin}-{end} de {totalCount} usuarios.</div>',
            'columns' => [
                ['class' => 'yii\grid\SerialColumn', 'headerOptions' => ['class' => 'text-secondary p-3']],
                'id',
                'username',
                'rol',
                [
                    'class' => ActionColumn::className(),
                    'header' => 'ACCIONES',
                    'headerOptions' => ['class' => 'text-secondary p-3 text-center'],
                    'contentOptions' => ['class' => 'text-center'],
                    'urlCreator' => fn($action, User $model) => Url::toRoute([$action, 'id' => $model->id]),
                    'buttons' => [
                        'view' => fn($u, $m) => Html::a('👁', $u, ['class' => 'mx-2 text-success fs-5']),
                        'update' => fn($u, $m) => Html::a('✏️', $u, ['class' => 'mx-2 text-warning fs-5']),
                        'delete' => fn($u, $m) => Html::a('🗑', $u, ['class' => 'mx-2 text-danger fs-5', 'data-method' => 'post', 'data-confirm' => '¿Seguro?']),
                    ]
                ],
            ],
        ]); ?>
        <?php Pjax::end(); ?>
    </div>
</div>