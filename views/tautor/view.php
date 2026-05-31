<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Tautor $model */

$this->title = 'Autor: ' . $model->idt_autor;
\yii\web\YiiAsset::register($this);
?>
<div class="tautor-view container my-5 font-sans">

    <div class="mb-2 text-muted small">
        <?= Html::a('Inicio', ['/site/home'], ['class' => 'text-decoration-none text-muted']) ?> 
        <span class="mx-1 text-secondary">›</span> 
        <?= Html::a('Autores', ['index'], ['class' => 'text-decoration-none text-muted']) ?> 
        <span class="mx-1 text-secondary">›</span> 
        <span class="text-dark fw-semibold">Detalles</span>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-normal text-dark m-0"><?= Html::encode($this->title) ?></h1>
        <div class="d-flex gap-2">
            <?= Html::a('Volver', ['index'], ['class' => 'btn btn-light border text-secondary px-3 fw-semibold']) ?>
            <?= Html::a('Editar', ['update', 'idt_autor' => $model->idt_autor], ['class' => 'btn btn-outline-warning px-3 fw-semibold']) ?>
            <?= Html::a('Eliminar', ['delete', 'idt_autor' => $model->idt_autor], [
                'class' => 'btn btn-outline-danger px-3 fw-semibold',
                'data' => [
                    'confirm' => '¿Seguro que deseas eliminar este registro?',
                    'method' => 'post',
                ],
            ]) ?>
        </div>
    </div>

    <div class="card shadow-sm border border-muted bg-white rounded-3 overflow-hidden p-4">
        <?= DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-bordered custom-view-table m-0'],
            'attributes' => [
                [
                    'attribute' => 'idt_autor',
                    'captionOptions' => ['class' => 'text-secondary font-sans text-uppercase small fw-semibold', 'style' => 'width: 25%; background-color: #f8fafc;'],
                    'valueOptions' => ['class' => 'fw-bold', 'style' => 'color: #0f4c3a;']
                ],
                [
                    'attribute' => 'cedula',
                    'captionOptions' => ['class' => 'text-secondary font-sans text-uppercase small fw-semibold', 'style' => 'background-color: #f8fafc;'],
                ],
                [
                    'attribute' => 'nombres_autor',
                    'captionOptions' => ['class' => 'text-secondary font-sans text-uppercase small fw-semibold', 'style' => 'background-color: #f8fafc;'],
                ],
                [
                    'attribute' => 'apellidos_autor',
                    'captionOptions' => ['class' => 'text-secondary font-sans text-uppercase small fw-semibold', 'style' => 'background-color: #f8fafc;'],
                ],
            ],
        ]) ?>
    </div>
</div>