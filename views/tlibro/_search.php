<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\TlibroSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="tlibro-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

    <?= $form->field($model, 'ISBN') ?>

    <?= $form->field($model, 'titulo_libro') ?>

    <?= $form->field($model, 'pagina_libro') ?>

    <?= $form->field($model, 'fpublicacion_libro') ?>

    <?= $form->field($model, 'resumen_libro') ?>

    <?php // echo $form->field($model, 'formato_libro') ?>

    <?php // echo $form->field($model, 'precio_libro') ?>

    <?php // echo $form->field($model, 't_editorial_idt_editorial') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
