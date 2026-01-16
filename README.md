Sistema de Gestión de Productos — CRUD Fullstack

Desarrollado por Nica
Aplicación fullstack que permite crear, listar, editar y eliminar productos.
Construida con Next.js (frontend) y Laravel (backend), siguiendo buenas prácticas modernas, separación de responsabilidades y arquitectura limpia.
Este proyecto demuestra dominio de:
- Componentes cliente/servidor en Next.js 13+
- Consumo de API REST
- CRUD completo con validaciones
- Comunicación entre frontend y backend
- Manejo de estado e interactividad
- Organización profesional del código

Tecnologías utilizadas
Frontend
- Next.js 13+
- React
- TailwindCSS
- Fetch API

Backend
- Laravel 10
- PHP 8+
- MySQL
- Eloquent ORM


Estructura del proyecto:

/backend      → API REST en Laravel
/frontend     → Aplicación en Next.js
README.md     → Documentación del proyecto

 Requisitos previos
Antes de iniciar, asegurate de tener instalado:
- Node.js (v18 o superior)
- PHP (8.1 o superior)
- Composer
- MySQL o MariaDB


Instalación y ejecución:

BACKEND:
Entrar en la carpeta: cd backend
Instalar dependencias: composer install
Copiar el archivo de retorno: cp .env.example .env
Configurar la base de datos en .env:    DB_DATABASE=productos
                                        DB_USERNAME=tu_usuario
                                        DB_PASSWORD=tu_contraseña
Generar la clave: php artisan key:generate
Ejecutar migraciones: php artisan migrate
Levantar el servidor: php artisan serve
El backend estará disponible en: http://127.0.0.1:8000

FRONTEND:
Entrar en la carpeta: cd frontend
Intalar dependencias: npm install 
Levantar el servidor: npm run dev
El frontend estará disponible en: http://localhost:3000


🧩 Funcionalidades principales
✔ Crear productos
Formulario con validaciones básicas y envío al backend.
✔ Listar productos
Vista principal con todos los productos registrados.
✔ Editar productos
Carga automática de datos y actualización mediante API.
✔ Eliminar productos
Botón interactivo con comunicación directa al backend.
✔ Arquitectura moderna
Separación entre Server Components y Client Components en Next.js.


🏁 Estado del proyecto
Proyecto completo y funcional, ideal para demostrar habilidades fullstack en entrevistas técnicas.

✨ Créditos
Proyecto desarrollado por Nica, con enfoque en buenas prácticas, claridad y funcionalidad real.
