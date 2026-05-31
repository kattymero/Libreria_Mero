<?php

/** @var yii\web\View $this */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Inicio - Panel Editorial';
?>
<div class="site-home font-sans">

    <div class="hero-editorial-banner position-relative overflow-hidden d-flex align-items-center" style="background: linear-gradient(135deg, #0b3d2e 0%, #164e3f 100%); min-height: 480px; margin-top: -15px;">
        <div class="position-absolute end-0 top-0 bottom-0 opacity-10 d-none d-lg-block" style="width: 50%; background: radial-gradient(circle, #ffffff 10%, transparent 80%); pointer-events: none;"></div>
        
        <div class="container my-5 position-relative z-1">
            <div class="row">
                <div class="col-lg-7 text-white px-4">
                    <span class="badge bg-white bg-opacity-10 text-uppercase tracking-wider px-3 py-2 rounded-pill small fw-semibold mb-3 border border-white border-opacity-20 style-label" style="letter-spacing: 1px; font-size: 11px;">
                        Sistema de Gestión Editorial v4.0
                    </span>
                    <h1 class="display-4 fw-normal mb-3 text-white" style="font-family: system-ui, -apple-system, sans-serif; letter-spacing: -1px; line-height: 1.15;">
                        Gestiona tu <br><span class="fst-italic text-opacity-90fw-light" style="color: #a7f3d0;">catálogo literario</span>
                    </h1>
                    <p class="fs-6 my-4 text-white text-opacity-75 font-sans fw-light" style="max-width: 540px; line-height: 1.6;">
                        Administra títulos, controla editoriales asignadas y organiza el catálogo completo de autores de forma centralizada y segura. Una herramienta académica diseñada para el profesional del libro.
                    </p>
                    
                    <div class="d-flex flex-wrap gap-3 pt-2">
                        <?= Html::a('Comienza ya &nbsp; →', ['/tlibro/index'], ['class' => 'btn btn-success px-4 py-2.5 fw-semibold text-white shadow-sm border-0', 'style' => 'background-color: #0f6148; border-radius: 6px; padding: 12px 28px;']) ?>
                        
                        <?= Html::a('Comprar Libros', ['/tlibro/catalogo'], ['class' => 'btn btn-outline-light px-4 py-2.5 fw-semibold', 'style' => 'border-radius: 6px; padding: 12px 28px; border-color: rgba(255,255,255,0.3);']) ?>
                    </div>
                </div>
            </div>
            
            <div class="row mt-5 pt-4 border-top border-white border-opacity-10 text-white text-opacity-90">
                <div class="col-6 col-md-3">
                    <div class="fs-3 fw-normal m-0" style="color: #a7f3d0;">50k+</div>
                    <div class="small text-uppercase tracking-wider text-white text-opacity-50 fw-semibold" style="font-size: 10px; letter-spacing: 0.5px;">Títulos</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="fs-3 fw-normal m-0" style="color: #a7f3d0;">1.2k</div>
                    <div class="small text-uppercase tracking-wider text-white text-opacity-50 fw-semibold" style="font-size: 10px; letter-spacing: 0.5px;">Editoriales</div>
                </div>
                <div class="col-6 col-md-3 mt-3 mt-md-0">
                    <div class="fs-3 fw-normal m-0" style="color: #a7f3d0;">24/7</div>
                    <div class="small text-uppercase tracking-wider text-white text-opacity-50 fw-semibold" style="font-size: 10px; letter-spacing: 0.5px;">Soporte</div>
                </div>
            </div>
        </div>
    </div>

    <div class="container my-5 py-4">
        <div class="row g-4 justify-content-center">
            
            <div class="col-md-4">
                <div class="card h-100 border border-muted bg-white p-4 rounded-3 shadow-sm transition-card">
                    <div class="text-success mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" class="bi bi-book-half" viewBox="0 0 16 16">
                          <path d="M8.5 2.687c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783"/>
                        </svg>
                    </div>
                    <h5 class="h6 fw-semibold text-dark mb-2">Curaduría Inteligente</h5>
                    <p class="text-secondary small m-0">Optimiza la visibilidad de tus obras con nuestro motor de recomendación académica y asignación por colecciones.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 border border-muted bg-white p-4 rounded-3 shadow-sm transition-card">
                    <div class="text-success mb-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" class="bi bi-shield-check" viewBox="0 0 16 16">
                          <path d="M5.338 1.59a61 61 0 0 0-2.837.856.48.48 0 0 0-.328.39c-.554 4.157.726 7.19 2.253 9.188a10.7 10.7 0 0 0 2.287 2.233c.346.244.652.244 1 .004a10.7 10.7 0 0 0 2.287-2.233c1.527-1.997 2.807-5.031 2.253-9.188a.48.48 0 0 0-.328-.39c-.656-.242-1.508-.54-2.837-.856a.48.48 0 0 0-.628.34A6 6 0 0 1 6.8 4a6 6 0 0 1-1.12-2.07.48.48 0 0 0-.342-.34zM7.4 6.158a.5.5 0 0 1 .715-.022l2.36 2.34a.5.5 0 0 1-.707.707L7.751 7.177 6.644 8.214a.5.5 0 1 1-.687-.727z"/>
                        </svg>
                    </div>
                    <h5 class="h6 fw-semibold text-dark mb-2">Seguridad e Integridad</h5>
                    <p class="text-secondary small m-0">Toda la base relacional entre autores, coautores y registros ISBN cuenta con validación estricta en tiempo real.</p>
                </div>
            </div>

        </div>
    </div>

</div>