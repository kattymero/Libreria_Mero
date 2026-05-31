<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Autorparticipa $model */

$this->title = 'Update Participation: ' . $model->id_autor_participa;
?>
<div class="autorparticipa-update container my-5 font-sans">

    <div class="mb-2 text-muted small">
        <?= Html::a('Catalog', ['/site/index'], ['class' => 'text-decoration-none text-muted']) ?> 
        <span class="mx-1 text-secondary">›</span> 
        <?= Html::a('Participaciones', ['index'], ['class' => 'text-decoration-none text-muted']) ?> 
        <span class="mx-1 text-secondary">›</span> 
        <?= Html::a($model->id_autor_participa, ['view', 'id_autor_participa' => $model->id_autor_participa], ['class' => 'text-decoration-none text-muted']) ?> 
        <span class="mx-1 text-secondary">›</span> 
        <span class="text-dark fw-semibold">Editar</span>
    </div>

    <div class="mb-4">
        <h1 class="h3 fw-normal text-dark m-0"><?= Html::encode($this->title) ?></h1>
        <p class="text-muted small m-0">Modifica el rol o los datos de la participación seleccionada.</p>
    </div>

    <div class="card shadow-sm border border-muted bg-white rounded-3 p-4 p-md-5" style="max-width: 680px;">
        <?= $this->render('_form', [
            'model' => $model,
        ]) ?>
    </div>

</div>