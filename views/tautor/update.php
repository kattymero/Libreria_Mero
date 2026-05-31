<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Tautor $model */

$this->title = 'Update Author: ' . $model->idt_autor;
?>
<div class="tautor-update container my-5 font-sans">

    <div class="mb-2 text-muted small">
        <?= Html::a('Inicio', ['/site/home'], ['class' => 'text-decoration-none text-muted']) ?> 
        <span class="mx-1 text-secondary">›</span> 
        <?= Html::a('Autores', ['index'], ['class' => 'text-decoration-none text-muted']) ?> 
        <span class="mx-1 text-secondary">›</span> 
        <?= Html::a($model->idt_autor, ['view', 'idt_autor' => $model->idt_autor], ['class' => 'text-decoration-none text-muted']) ?> 
        <span class="mx-1 text-secondary">›</span> 
        <span class="text-dark fw-semibold">Editar</span>
    </div>

    <div class="mb-4">
        <h1 class="h3 fw-normal text-dark m-0"><?= Html::encode($this->title) ?></h1>
        <p class="text-muted small m-0">Modifica la información correspondiente del autor seleccionado.</p>
    </div>

    <div class="card shadow-sm border border-muted bg-white rounded-3 p-4 p-md-5" style="max-width: 680px;">
        <?= $this->render('_form', [
            'model' => $model,
        ]) ?>
    </div>

</div>