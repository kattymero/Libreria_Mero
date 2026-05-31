<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use app\models\Teditorial;

/** @var yii\web\View $this */
/** @var app\models\Tlibro $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="tlibro-form custom-mero-form">

    <?php $form = ActiveForm::begin([
        'options' => ['enctype' => 'multipart/form-data'],
        'fieldConfig' => [
            'options' => ['class' => 'mb-4'], 
            'labelOptions' => ['class' => 'form-label text-secondary font-sans small fw-semibold text-uppercase', 'style' => 'letter-spacing: 0.5px;'],
            'inputOptions' => ['class' => 'form-control login-input font-sans py-2 px-3'],
            'errorOptions' => ['class' => 'invalid-feedback small'],
        ],
    ]); ?>

    <?= $form->field($model, 'imageFile')->fileInput([
        'class' => 'form-control login-input font-sans py-2 px-3'
    ]) ?>

    <?= $form->field($model, 'ISBN')->textInput([
        'maxlength' => true,
        'placeholder' => 'Ej. 978-3-16-148410-0'
    ]) ?>

    <?= $form->field($model, 'titulo_libro')->textInput([
        'maxlength' => true,
        'placeholder' => 'Ej. Cien años de soledad'
    ]) ?>

    <?= $form->field($model, 'pagina_libro')->textInput([
        'type' => 'number',
        'placeholder' => 'Ej. 496'
    ]) ?>

    <?= $form->field($model, 'fpublicacion_libro')->textInput([
        'type' => 'datetime-local',
        'value' => $model->fpublicacion_libro ? date('Y-m-d\TH:i', strtotime($model->fpublicacion_libro)) : date('Y-m-d\TH:i')
    ]) ?>

    <?= $form->field($model, 'resumen_libro')->textarea([
        'rows' => 5,
        'class' => 'form-control login-input font-sans py-2 px-3',
        'placeholder' => 'Escribe una breve sinopsis o resumen del libro...'
    ]) ?>

    <?= $form->field($model, 'formato_libro')->textInput([
        'maxlength' => true,
        'placeholder' => 'Ej. Tapa blanda, Digital, Bolsillo'
    ]) ?>

    <?= $form->field($model, 'precio_libro')->textInput([
        'type' => 'number', 
        'step' => '0.01',
        'placeholder' => 'Ej. 19.99'
    ]) ?>

    <?= $form->field($model, 't_editorial_idt_editorial')->dropDownList(
        ArrayHelper::map(Teditorial::find()->all(), 'idt_editorial', 'nombre_editorial'),
        [
            'prompt' => '--- Seleccione una Editorial ---',
            'class' => 'form-select login-input font-sans py-2 px-3'
        ]
    ) ?>

    <div class="form-group d-flex justify-content-end gap-2 pt-3 border-top mt-4">
        <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-light border text-secondary px-4 fw-semibold font-sans']) ?>
        <?= Html::submitButton('Guardar Registro', [
            'class' => 'btn btn-success btn-mero-create text-white px-4 fw-semibold font-sans'
        ]) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>