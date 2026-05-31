<?php

/** @var yii\web\View $this */

use yii\helpers\Url;

$this->title = 'Librería Mero - Inicio';
?>
<div class="site-index">

    <div class="hero-banner d-flex align-items-center">
        <div class="container hero-container">
            <div class="row">
                <div class="col-md-6 text-white hero-content">
                    <h1 class="hero-title fw-bold">Gestiona tu catálogo literario</h1>
                    <p class="hero-subtitle my-4">
                        Administra títulos, controla editoriales asignadas y organiza el catálogo completo de autores de forma centralizada y segura.
                    </p>
                    <a href="<?= Url::to(['/site/login']) ?>" class="btn btn-explorar px-4 py-2 text-white">
                        Comienza ya <span class="ms-2">→</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="comunidad-section py-5">
        <div class="container">
            <div class="row align-items-center g-4">
                
                <div class="col-lg-6">
                    <h2 class="section-title fw-normal mb-3">Únete al Círculo de Lectores</h2>
                    <p class="text-muted mb-4">
                        Recibe recomendaciones personalizadas, acceso exclusivo a preventas y crónicas literarias directamente en tu bandeja de entrada.
                    </p>
                    <form class="d-flex subscription-form gap-2">
                        <input type="email" class="form-control" placeholder="Tu correo electrónico" required>
                        <button type="submit" class="btn btn-suscribir px-4">Suscribirse</button>
                    </form>
                </div>

                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="card card-beneficio text-center p-4 border h-100">
                                <div class="icon-wrapper mb-3 text-success">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-truck" viewBox="0 0 16 16">
                                        <path d="M0 3.5A1.5 1.5 0 0 1 1.5 2h9A1.5 1.5 0 0 1 12 3.5V5h1.02a1.5 1.5 0 0 1 1.17.563l1.481 1.85a1.5 1.5 0 0 1 .329.938V10.5a1.5 1.5 0 0 1-1.5 1.5H14a2 2 0 1 1-4 0H5a2 2 0 1 1-3.998-.085A1.5 1.5 0 0 1 0 10.5zm1.294 7.456A2 2 0 0 1 4.737 11h5.526a2 2 0 0 1 3.442 0H14.5a.5.5 0 0 0 .5-.5V8.35a.5.5 0 0 0-.11-.312l-1.48-1.85A.5.5 0 0 0 13.02 6H12v4.5a.5.5 0 0 0 .5.5H1.5a.5.5 0 0 0-.5-.5v-7a.5.5 0 0 0 .5-.5h9a.5.5 0 0 0 .5.5V5H1.5a.5.5 0 0 0-.5.5v5.138c0 .323.14.63.394.818M11 11.5a1 1 0 1 0 2 0 1 1 0 0 0-2 0m-7.25 0a1 1 0 1 0 2 0 1 1 0 0 0-2 0"/>
                                    </svg>
                                </div>
                                <h5 class="fw-normal mb-1 fs-6">Control Editorial</h5>
                                <p class="text-muted small mb-0">Distribución y seguimiento</p>
                            </div>
                        </div>
                        
                        <div class="col-sm-6">
                            <div class="card card-beneficio text-center p-4 border h-100">
                                <div class="icon-wrapper mb-3 text-success">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor" class="bi bi-book" viewBox="0 0 16 16">
                                        <path d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783"/>
                                    </svg>
                                </div>
                                <h5 class="fw-normal mb-1 fs-6">Registro Integrado</h5>
                                <p class="text-muted small mb-0">Libros, autores y obras</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</div>