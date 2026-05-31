<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Tlibro;
use app\models\Tautor;

/** @var yii\web\View $this */
/** @var app\models\Autorparticipa $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="autorparticipa-form custom-mero-form">

    <?php $form = ActiveForm::begin([
        'fieldConfig' => [
            'options' => ['class' => 'mb-4'], 
            'labelOptions' => ['class' => 'form-label text-secondary font-sans small fw-semibold text-uppercase', 'style' => 'letter-spacing: 0.5px;'],
            'inputOptions' => ['class' => 'form-control login-input font-sans py-2 px-3'],
            'errorOptions' => ['class' => 'invalid-feedback small'],
        ],
    ]); ?>

    <?= $form->field($model, 't_libro_ISBN')->dropDownList(
        ArrayHelper::map(Tlibro::find()->all(), 'ISBN', 'titulo_libro'),
        [
            'prompt' => '--- Seleccione un Libro ---',
            'class' => 'form-select login-input font-sans py-2 px-3'
        ]
    ) ?>

    <?= $form->field($model, 't_autor_idt_autor')->dropDownList(
        ArrayHelper::map(
            Tautor::find()->select(['idt_autor', "CONCAT(nombres_autor, ' ', apellidos_autor) AS nombre_completo"])->asArray()->all(),
            'idt_autor',
            'nombre_completo'
        ),
        [
            'prompt' => '--- Seleccione un Autor ---',
            'class' => 'form-select login-input font-sans py-2 px-3'
        ]
    ) ?>

    <?= $form->field($model, 'tipo_participacion_autor')->textInput([
        'maxlength' => true, 
        'placeholder' => 'Ej. Traductor, Ilustrador, Coautor'
    ]) ?>

    <div class="form-group d-flex justify-content-end gap-2 pt-3 border-top mt-4">
        <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-light border text-secondary px-4 fw-semibold font-sans']) ?>
        <?= Html::submitButton('Guardar Registro', [
            'class' => 'btn btn-success btn-mero-create text-white px-4 fw-semibold font-sans'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>