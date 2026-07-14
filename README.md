# Sistema Monolítico Transaccional de Facturación e Inventario 🛒

> 📌 **Proyecto personal de portafolio.** Este sistema fue desarrollado como proyecto de práctica y aprendizaje para demostrar habilidades de desarrollo full-stack con PHP. No representa un producto comercial activo ni está afiliado a ninguna empresa.

Sistema web monolítico de facturación y control de inventario, con sincronización concurrente de ventas y stock en tiempo real, pensado para mitigar colisiones transaccionales cuando múltiples cajas o puntos de venta operan simultáneamente.

📅 **Periodo de desarrollo:** abril - junio de 2023

## ✨ Características

- 🧾 **Facturación** de ventas con detalle de ítems, formas de pago y series.
- 📦 **Control de inventario** (productos, categorías, subcategorías, marcas, movimientos de stock).
- 🏬 **Multi-almacén / multi-bodega**, con traslados entre bodegas.
- 👥 **Gestión de clientes y proveedores**, incluyendo facturas de proveedor y cuentas por cobrar/pagar.
- 💰 **Módulo de caja**, cuadres de caja diarios, control de turnos y denominaciones.
- 🏦 **Módulo bancario** y control de tarjetas/formas de pago.
- 🧮 **Retenciones** (fuente e IVA) y facturación electrónica (XML).
- 🔐 **Administración de usuarios, roles, menús y permisos** por programa/pantalla.
- 🌎 Catálogos de países, ciudades y otras tablas de referencia.

## 🛠️ Stack Tecnológico

| Capa | Tecnología |
|---|---|
| Backend | PHP |
| Frontend | JavaScript, jQuery, Bootstrap |
| Base de datos | MySQL |
| Servidor | Apache |
| Arquitectura | Sistema monolítico transaccional |

## 📁 Estructura del proyecto

```
├── index.html            # Entrada principal / menú de navegación
├── index.php             # Login del sistema
├── php/
│   ├── Conexion.php       # Conexión a la base de datos
│   └── validarUsuario.php # Validación de credenciales
├── html/
│   └── facturacion.php   # Módulo de facturación
├── css/
│   └── bootstrap-4.6.0/
├── assets/
│   ├── css/
│   └── img/
└── database/
    └── dump.sql           # Script de base de datos
```

## ⚙️ Instalación

### Requisitos previos

- Servidor con **Apache** y **PHP**
- **MySQL** (probado con MySQL 8.0)
- Un navegador web moderno

### Pasos

1. **Clona el repositorio**
   ```bash
   git clone https://github.com/tu-usuario/tu-repositorio.git
   ```

2. **Coloca el proyecto en tu servidor local**
   Copia la carpeta del proyecto dentro del directorio raíz de tu servidor (por ejemplo, `htdocs` en XAMPP).

3. **Importa la base de datos**
   Este proyecto incluye un dump SQL con la estructura completa de la base de datos. Impórtalo con:
   ```bash
   mysql -u tu_usuario -p < database/dump.sql
   ```
   Esto creará la base de datos y todas las tablas necesarias (almacenes, clientes, facturas, inventario, etc.).

4. **Configura la conexión a la base de datos**
   Edita `php/Conexion.php` con tus credenciales de conexión (host, usuario, contraseña y nombre de la base de datos).

5. **Ejecuta el proyecto**
   Abre tu navegador y visita:
   ```
   http://localhost/tu-proyecto/index.php
   ```

## 🔒 Notas de seguridad

Este proyecto fue desarrollado con fines de aprendizaje, por lo que aún tiene puntos pendientes antes de considerarse apto para producción:

- Migrar las consultas SQL a **sentencias preparadas (prepared statements)** para prevenir inyección SQL.
- Revisar el manejo de contraseñas y aplicar **hashing moderno** (`password_hash()` con bcrypt).
- Anonimizar cualquier dato real de clientes, ventas o marcas antes de compartir públicamente el dump de base de datos.

## 🗺️ Roadmap

- [ ] Migrar consultas a sentencias preparadas
- [ ] Modernizar el hashing de contraseñas
- [ ] Documentar el modelo de datos completo
- [ ] Agregar pruebas automatizadas

## 🎯 Objetivo del proyecto

Este repositorio forma parte de mi portafolio como desarrollador y busca demostrar experiencia práctica en:

- Diseño y modelado de bases de datos relacionales complejas
- Desarrollo backend con PHP
- Integración frontend con Bootstrap y jQuery
- Lógica transaccional aplicada a sistemas de punto de venta

## 📄 Licencia

Este proyecto está bajo la licencia **MIT**. Consulta el archivo `LICENSE` para más detalles.

## 📬 Contacto

Desarrollado por [tu nombre] como proyecto personal de portafolio. ¿Preguntas o sugerencias? No dudes en contactarme.
