<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Teditorial $model */

$this->title = 'Create Editorial';
?>
<div class="teditorial-create container my-5 font-sans">

    <div class="mb-2 text-muted small">
        <?= Html::a('Inicio', ['/site/home'], ['class' => 'text-decoration-none text-muted']) ?> 
        <span class="mx-1 text-secondary">›</span> 
        <?= Html::a('Editoriales', ['index'], ['class' => 'text-decoration-none text-muted']) ?> 
        <span class="mx-1 text-secondary">›</span> 
        <span class="text-dark fw-semibold">Nuevo</span>
    </div>

    <div class="mb-4">
        <h1 class="h3 fw-normal text-dark m-0"><?= Html::encode($this->title) ?></h1>
        <p class="text-muted small m-0">Añade una nueva editorial al catálogo centralizado de la librería.</p>
    </div>

    <div class="card shadow-sm border border-muted bg-white rounded-3 p-4 p-md-5" style="max-width: 680px;">
        <?= $this->render('_form', [
            'model' => $model,
        ]) ?>
    </div>

</div>