<?php
use yii\helpers\Html;
$this->title = 'Editar Usuario: ' . $model->id;
?>
<div class="user-update container my-5 font-sans">
    <div class="mb-2 text-muted small">
        <?= Html::a('Inicio', ['/site/home'], ['class' => 'text-decoration-none text-muted']) ?>
        <span class="mx-1 text-secondary">›</span> 
        <?= Html::a('Usuarios', ['index'], ['class' => 'text-decoration-none text-muted']) ?> 
        <span class="mx-1 text-secondary">›</span> 
        <span class="text-dark fw-semibold">Editar</span>
    </div>
    <div class="card shadow-sm border border-muted bg-white rounded-3 p-4 p-md-5" style="max-width: 600px;">
        <?= $this->render('_form', ['model' => $model]) ?>
    </div>
</div>