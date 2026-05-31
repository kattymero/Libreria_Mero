<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Tlibro $model */

$this->title = 'Create Book';
?>
<div class="tlibro-create container my-5 font-sans">

    <div class="mb-2 text-muted small">
        <?= Html::a('Inicio', ['/site/home'], ['class' => 'text-decoration-none text-muted']) ?> 
        <span class="mx-1 text-secondary">›</span> 
        <?= Html::a('Libros', ['index'], ['class' => 'text-decoration-none text-muted']) ?> 
        <span class="mx-1 text-secondary">›</span> 
        <span class="text-dark fw-semibold">Nuevo</span>
    </div>

    <div class="mb-4">
        <h1 class="h3 fw-normal text-dark m-0"><?= Html::encode($this->title) ?></h1>
        <p class="text-muted small m-0">Ingresa un nuevo ejemplar bibliográfico al inventario activo.</p>
    </div>

    <div class="card shadow-sm border border-muted bg-white rounded-3 p-4 p-md-5" style="max-width: 720px;">
        <?= $this->render('_form', [
            'model' => $model,
        ]) ?>
    </div>

</div>