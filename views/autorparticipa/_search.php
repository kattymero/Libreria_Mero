<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\AutorparticipaSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="autorparticipa-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

    <?= $form->field($model, 't_libro_ISBN') ?>

    <?= $form->field($model, 'id_autor_participa') ?>

    <?= $form->field($model, 't_autor_idt_autor') ?>

    <?= $form->field($model, 'tipo_participacion_autor') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
