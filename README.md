# Hola Mundo PHP con Docker y MySQL 

Este proyecto es un ejemplo básico de cómo levantar una aplicación web **PHP** que se conecta a una **base de datos MySQL** usando **Docker Compose**.

---

##  Estructura del proyecto


hola-mundo-docker/
│
├── docker-compose.yml # Definición de servicios: PHP + MySQL
├── Dockerfile # Dockerfile para instalar extensiones PHP (mysqli)
└── src/
└── index.php # Aplicación PHP "Hola Mundo"


---

## ⚙ Requisitos

- Docker Desktop (con WSL2 activado en Windows)
- Docker Compose v2
- Windows 10/11 o Linux/macOS
- CPU con soporte de virtualización (VT-x / AMD-V)

---

##  Cómo levantar el proyecto

1. Clona el repositorio:

```bash
git clone <URL_REPO>
cd hola-mundo-docker

Levanta los contenedores:

docker compose up -d --build

Accede a la aplicación en tu navegador:

http://localhost:8080

Deberías ver:

Hola Mundo desde PHP con Docker 
Conectado exitosamente a MySQL!
 Contenedores incluidos
Servicio	Imagen / Build	Puerto	Descripción
web	php:8.2-apache + mysqli	8080	Aplicación PHP
db	mysql:8.0	3306	Base de datos MySQL
 Notas técnicas

Dockerfile instala la extensión mysqli que no viene por defecto en la imagen oficial de PHP.

docker-compose.yml usa depends_on para asegurar que MySQL se intente iniciar antes que PHP, pero PHP podría necesitar esperar unos segundos más.

Se recomienda usar variables de entorno para credenciales en proyectos más grandes.

 Mejoras posibles

Agregar PDO u otras extensiones de PHP.

Implementar healthcheck en Docker Compose para que PHP espere a que MySQL esté listo.

Separar la configuración en .env para mayor seguridad.

Integrar con GitHub Actions para build automático de contenedores.

 Autor

Yntoxicboy - Proyecto de práctica de Docker y PHP
