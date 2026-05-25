# ProviEmplea API - Evaluación U3 Desarrollo Backend

## Integrantes

- Pía Alarcón

## Descripción del proyecto

ProviEmplea API es una solución backend desarrollada para la plataforma ProviEmplea, orientada a apoyar un modelo de búsqueda inversa de empleo para vecinos y vecinas de Providencia.

La plataforma permite que las empresas busquen talentos según experiencia, formación, competencias y condiciones laborales, evitando exponer datos personales sensibles mediante el uso de CV ciego.

## Stack tecnológico

- PHP 8.4
- Laravel 11
- MySQL 8.0
- Docker
- Docker Compose
- Swagger / OpenAPI 3.0

## Requisitos previos

- Docker Desktop instalado y funcionando.
- Git instalado.
- Navegador web.
- Visual Studio Code.

## Instalación del proyecto

Clonar el repositorio:

```bash
git clone URL_DEL_REPOSITORIO
cd proviemplea_eva3/backend
```

## Levantar contenedores:

```bash
docker compose up -d --build
```

## Instalar dependencias:

```bash
docker compose exec app composer install
```

## Configurar archivo .env:

```env
APP_NAME="ProviEmplea API"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8080

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=proviemplea
DB_USERNAME=proviemplea_user
DB_PASSWORD=proviemplea_pass

SESSION_DRIVER=file
QUEUE_CONNECTION=sync
CACHE_STORE=file

L5_FORMAT_TO_USE_FOR_DOCS=yaml
```


## Ejecutar migraciones:

```bash
docker compose exec app php artisan migrate
```
## Rutas principales

Health

```http
GET /api/health
```

## Personas
```http
GET /api/personas
POST /api/personas
GET /api/personas/{id}
PUT /api/personas/{id}
DELETE /api/personas/{id}
PATCH /api/personas/{id}/validar
```

## Empresas
```http
GET /api/empresas
POST /api/empresas
GET /api/empresas/{id}
PUT /api/empresas/{id}
DELETE /api/empresas/{id}
PATCH /api/empresas/{id}/validar
```

## Administración
```http
GET /api/admin/contactos
POST /api/admin/contactos
PATCH /api/admin/contactos/{id}/estado
GET /api/admin/estadisticas
```


## Documentación Swagger

El contrato principal de la API se encuentra en el archivo:

```text
swagger.yaml
```

La documentación visual de la API se puede revisar mediante Swagger UI en la siguiente ruta:

```text
http://localhost:8080/swagger-ui.html
```

Ruta alternativa de acceso a la documentación:

```text
http://localhost:8080/documentacion
```

El archivo `swagger.yaml` documenta los endpoints principales de la API, incluyendo operaciones CRUD, parámetros, cuerpos de solicitud, respuestas esperadas, códigos de error y estructuras de datos utilizadas por la plataforma ProviEmplea.

---

## Consideraciones de seguridad y CV ciego

El endpoint público:

```http
GET /api/personas
```

entrega los talentos en formato **CV ciego**, evitando exponer datos personales como email, teléfono o comprobante de residencia.

Esto permite reducir sesgos en los procesos de selección y se ajusta al objetivo de ProviEmplea de promover procesos de empleabilidad más transparentes, inclusivos y libres de discriminación arbitraria.

---

## Pruebas realizadas

Se probaron correctamente las siguientes operaciones de la API:

- Creación de talento.
- Listado de talentos en formato CV ciego.
- Creación de empresa.
- Validación de persona.
- Validación de empresa.
- Creación de solicitud de contacto.
- Cambio de estado de solicitud.
- Consulta de estadísticas administrativas.
- Visualización del contrato OpenAPI mediante Swagger UI.

---

## Comandos útiles

Ver contenedores activos:

```bash
docker compose ps
```

Ver rutas registradas en Laravel:

```bash
docker compose exec app php artisan route:list
```

Limpiar caché de Laravel:

```bash
docker compose exec app php artisan optimize:clear
```

Detener contenedores:

```bash
docker compose down
```

Levantar nuevamente los contenedores:

```bash
docker compose up -d
```

Reconstruir contenedores:

```bash
docker compose up -d --build
```

---

## Entregables

Los entregables considerados para la Evaluación U3 son:

- Código fuente completo del proyecto.
- Archivo `swagger.yaml`.
- Archivo `README.md`.
- Archivo `docker-compose.yaml`.
- Repositorio GitHub llamado `proviemplea_eva3`.
- Archivo comprimido `.zip` con la misma versión del código subido al repositorio.