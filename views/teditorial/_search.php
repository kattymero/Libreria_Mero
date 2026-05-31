<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\TeditorialSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="teditorial-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

    <?= $form->field($model, 'idt_editorial') ?>

    <?= $form->field($model, 'nombre_editorial') ?>

    <?= $form->field($model, 'nombreDirector_editorial') ?>

    <?= $form->field($model, 'apellidoDirector_editorial') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
