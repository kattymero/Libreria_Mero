<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Iniciar Sesión';
?>
<div class="site-login d-flex align-items-center justify-content-center">
    <div class="login-card shadow-sm border">
        
        <div class="text-center mb-4">
            <h2 class="login-brand-title">Librería Mero</h2>
            <p class="text-muted small">Ingresa tus credenciales para acceder a la plataforma</p>
        </div>

        <?php $form = ActiveForm::begin([
            'id' => 'login-form',
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'labelOptions' => ['class' => 'form-label text-secondary small fw-bold mb-1'],
                'inputOptions' => ['class' => 'form-control login-input'],
                'errorOptions' => ['class' => 'invalid-feedback small'],
            ],
        ]); ?>

        <?= $form->field($model, 'username')->textInput([
            'autofocus' => true, 
            'placeholder' => 'Nombre de usuario o correo'
        ])->label('Usuario') ?>

        <?= $form->field($model, 'password')->passwordInput([
            'placeholder' => '••••••••'
        ])->label('Contraseña') ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <?= $form->field($model, 'rememberMe')->checkbox([
                'template' => "<div class=\"form-check login-checkbox\">{input} {label}</div>\n{error}",
                'labelOptions' => ['class' => 'form-check-label text-muted small']
            ])->label('Recordar mi sesión') ?>
        </div>

        <div class="form-group mb-3">
            <?= Html::submitButton('Ingresar al Sistema', [
                'class' => 'btn btn-login-submit w-100 py-2 fw-bold', 
                'name' => 'login-button'
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>

        <div class="login-help-box mt-4 p-3 rounded text-center">
            <span class="d-block text-secondary small fw-bold mb-1">Acceso de Demostración:</span>
            <code class="text-dark small">admin / admin</code> <span class="text-muted mx-1">|</span> <code class="text-dark small">demo / demo</code>
        </div>

    </div>
</div>