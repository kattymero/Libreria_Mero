<?php
/** @var yii\web\View $this */
use yii\helpers\Html;

$this->title = 'Panel de Administración';
?>

<div class="site-home-admin container mt-5">
    <div class="p-5 mb-4 bg-light rounded-3 shadow-sm border">
        <h1 class="display-5 fw-bold text-dark">Bienvenido, Administrador</h1>
        <p class="lead">Desde aquí puedes gestionar los usuarios y la configuración global del sistema.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card h-100 border-primary">
                <div class="card-body">
                    <h5 class="card-title text-primary">Gestión de Usuarios</h5>
                    <p class="card-text">Administra las cuentas, roles y accesos al sistema de la librería.</p>
                    <?= Html::a('Ver Usuarios', ['/user/index'], ['class' => 'btn btn-primary']) ?>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100 border-secondary">
                <div class="card-body">
                    <h5 class="card-title text-secondary">Reportes y Configuración</h5>
                    <p class="card-text">Accede a las configuraciones globales y bitácoras del sistema.</p>
                    <button class="btn btn-secondary disabled">En desarrollo</button>
                </div>
            </div>
        </div>
    </div>
</div>