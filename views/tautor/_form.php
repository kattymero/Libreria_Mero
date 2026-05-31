<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Tautor $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="tautor-form custom-mero-form">

    <?php $form = ActiveForm::begin([
        'fieldConfig' => [
            'options' => ['class' => 'mb-4'], 
            'labelOptions' => ['class' => 'form-label text-secondary font-sans small fw-semibold text-uppercase', 'style' => 'letter-spacing: 0.5px;'],
            'inputOptions' => ['class' => 'form-control login-input font-sans py-2 px-3'],
            'errorOptions' => ['class' => 'invalid-feedback small'],
        ],
    ]); ?>

    <?= $form->field($model, 'cedula')->textInput([
        'maxlength' => true,
        'placeholder' => 'Ej. 1726354890'
    ]) ?>

    <?= $form->field($model, 'nombres_autor')->textInput([
        'maxlength' => true,
        'placeholder' => 'Ej. Gabriel José'
    ]) ?>

    <?= $form->field($model, 'apellidos_autor')->textInput([
        'maxlength' => true,
        'placeholder' => 'Ej. García Márquez'
    ]) ?>

    <div class="form-group d-flex justify-content-end gap-2 pt-3 border-top mt-4">
        <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-light border text-secondary px-4 fw-semibold font-sans']) ?>
        <?= Html::submitButton('Guardar Registro', [
            'class' => 'btn btn-success btn-mero-create text-white px-4 fw-semibold font-sans'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>