# 🏠 StayFlow Elite - Property Management System

**StayFlow Elite** es una plataforma de gestión inmobiliaria de alto rendimiento diseñada para la administración de alojamientos premium. Este proyecto combina una arquitectura robusta en **Laravel 11** con una interfaz de usuario vanguardista basada en **Glassmorphism** y **Atomic Design**.

![Versión](https://img.shields.io/badge/Version-1.0.0-6366f1)
![Laravel](https://img.shields.io/badge/Framework-Laravel%2011-ff2d20)
![Status](https://img.shields.io/badge/Status-Academic_Project-success)

---

## 🚀 Características Principales

* **Gestión Integral (CRUD):** Registro, edición, visualización y eliminación de propiedades en tiempo real sin recarga de página (AJAX/Fetch API).
* **Base de Datos Masiva:** Sistema pre-cargado con **300 apartamentos** reales distribuidos en **60 ubicaciones** de España mediante un `DatabaseSeeder` optimizado.
* **Interfaz "Nivel Dios":** * Diseño Dark Mode con efectos de Glassmorphism.
    * Filtros dinámicos por ciudad y provincia.
    * Sistema de imágenes inteligentes: cada propiedad muestra una fotografía de interior única mediante `LoremFlickr` integrado.
* **Experiencia de Usuario (UX):** Micro-interacciones en botones, estados de hover neón y carga asíncrona de datos.

## 🛠️ Stack Tecnológico

* **Backend:** PHP 8.2 + Laravel 11.
* **Frontend:** HTML5, CSS3 Moderno (Variables CSS, Mesh Gradients), JavaScript (ES6+).
* **Base de Datos:** SQLite / MySQL (Soporta migraciones completas).
* **API:** Arquitectura RESTful para la comunicación de datos.

---

## 📦 Instalación y Configuración

Sigue estos pasos para desplegar el proyecto localmente:

1. **Clonar el repositorio:**
   ```bash
   git clone [https://github.com/tu-usuario/stayflow-elite.git](https://github.com/tu-usuario/stayflow-elite.git)
   cd stayflow-elite


2. **Instalar dependencias:**
composer install
npm install

3. **Configurar el entorno::**
cp .env.example .env
php artisan key:generate

4. **Migraciones y Seeding (Crítico para ver los 300 pisos):**
php artisan migrate:fresh --seed

5. **Lanzar el servidor:**
php artisan serve

📸 Capturas de Pantalla
Dashboard Principal: Vista de rejilla con tarjetas de propiedades y panel de filtrado lateral. Gestión Avanzada: Modal de edición rápida y botones de acción con respuesta visual inmediata.

![alt text](image.png)


🎓 Contexto 
Este proyecto ha sido desarrollado como parte de un estudio personal sobre la integración de Laravel como API Engine y la creación de interfaces de usuario de alta fidelidad sin dependencia de librerías externas pesadas.

Autor:Sergio Márquez Durante

Fecha: 15 De Enero 2026

Enfoque: Escalabilidad de datos y UX/UI de vanguardia.

<p align="center"> Desarrollado por Sergio Márquez para el sector PropTech. </p>