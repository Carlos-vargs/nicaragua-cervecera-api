<p align="center">
    <img src="resources/assets/logo.png" width="250" alt="Nicaragua Cervecera Logo">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/docker-ready-blue?logo=docker&logoColor=white" alt="Docker">
  <img src="https://img.shields.io/badge/laravel-sanctum-orange?logo=laravel&logoColor=white" alt="Sanctum">
  <img src="https://img.shields.io/badge/api-available-brightgreen?logo=fastapi&logoColor=white" alt="API">
  <img src="https://img.shields.io/badge/api--rest-implemented-success?logo=postman&logoColor=white" alt="API REST">
</p>

# Nicaragua Cervecera API

API REST desarrollada en **Laravel** para la gestión de pedidos, productos, facturación y usuarios de **Nicaragua Cervecera**, un bar y restaurante dedicado a la producción y comercialización de cervezas artesanales en Nicaragua.

Esta API permite administrar usuarios, roles, permisos, órdenes, productos y facturas, facilitando la integración con sistemas internos y aplicaciones móviles.

## Pasos de instalación

1. Clonar el repositorio:

```bash
  git clone https://github.com/Carlos-vargs/nicaragua-cervecera-api

```

2. Nos ubicamos dentro del repositorio una vez clonado con el comando siguiente:

```bash
  cd nicaragua-cervecera-api
```

3. Instalar dependencias:

```bash
 composer install
```

4. Luego de esto dependiendo del entorno(Entorno recomendado: Docker), ejecutamos el siguiente comando para generar la key de Laravel:

```bash
php artisan key:generate
```

5. Copiar el archivo de entorno **env** y configurarlo:

```bash
cp .env.example .env
```

6. Ejecutar migraciones y seeders:

```bash
php artisan migrate --seed
```

7. Iniciar el servidor(En caso de usar Docker no es necesario levantar el servidor):

```bash
php artisan serve
```

## Endpoints disponibles

### Autenticación

- `POST /api/login` → Iniciar sesión y obtener token
- `POST /api/register` → Registrar nuevo usuario

---

### Usuarios

- `GET /api/users` → Listar todos los usuarios
- `GET /api/users/{id}` → Mostrar un usuario por ID
- `POST /api/users` → Crear un usuario
- `PUT /api/users/{id}` → Actualizar un usuario
- `DELETE /api/users/{id}` → Eliminar un usuario

---

### Productos

- `GET /api/products` → Listar productos
- `GET /api/products/{id}` → Mostrar un producto por ID
- `POST /api/products` → Crear producto
- `PUT /api/products/{id}` → Actualizar producto
- `DELETE /api/products/{id}` → Eliminar producto

---

### Órdenes

- `GET /api/orders` → Listar órdenes
- `GET /api/orders/{id}` → Mostrar una orden
- `POST /api/orders` → Crear orden
- `PUT /api/orders/{id}` → Actualizar orden
- `DELETE /api/orders/{id}` → Eliminar orden

---

### Facturas

- `GET /api/invoices` → Listar facturas
- `GET /api/invoices/{id}` → Mostrar una factura por ID
- `POST /api/invoices` → Crear factura
- `PUT /api/invoices/{id}` → Actualizar factura
- `DELETE /api/invoices/{id}` → Eliminar factura

---

### Roles

- `POST /api/roles` → Crear un rol
- `POST /api/assign-role` → Asigna un rol a un usuario
- `POST /api/remove-role` → Remueve un rol de un usuario

---

### Permisos

- `POST /api/permissions` → Crear un permiso
- `POST /api/assign-permission` → Asigna un permiso a un rol
- `POST /api/assign-permission-user` → Asigna un permiso directamente a un usuario
- `POST /api/remove-permission` → Remueve un permiso de un rol
- `PPOST /api/remove-permission-user` → Remueve un permiso de un usuario
### Ejemplos de uso

#### Crear usuario

```bash
POST http://nicaragua-cervecera-api.test/api/users
Content-Type: application/json
Authorization: Bearer {TOKEN}

{
  "name": "usertest",
  "email": "test@example.com",
  "password": "12345678"
}
```

