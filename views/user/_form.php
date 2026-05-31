<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="user-form custom-mero-form">

    <?php $form = ActiveForm::begin([
        'fieldConfig' => [
            'options' => ['class' => 'mb-4'], 
            'labelOptions' => ['class' => 'form-label text-secondary font-sans small fw-semibold text-uppercase', 'style' => 'letter-spacing: 0.5px;'],
            'inputOptions' => ['class' => 'form-control login-input font-sans py-2 px-3'],
            'errorOptions' => ['class' => 'invalid-feedback small'],
        ],
    ]); ?>

    <?= $form->field($model, 'username')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'password')->passwordInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'rol')->dropDownList(
        [ 'admin' => 'Admin', 'usuario' => 'Usuario' ], 
        ['prompt' => '--- Seleccione un Rol ---', 'class' => 'form-select login-input font-sans py-2 px-3']
    ) ?>

    <div class="form-group d-flex justify-content-end gap-2 pt-3 border-top mt-4">
        <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-light border text-secondary px-4 fw-semibold font-sans']) ?>
        <?= Html::submitButton($model->isNewRecord ? 'Crear Usuario' : 'Guardar Cambios', [
            'class' => 'btn btn-success btn-mero-create text-white px-4 fw-semibold font-sans'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>