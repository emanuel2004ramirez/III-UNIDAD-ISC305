<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Base ISC305

MiPOS usa Laravel 12. Para iniciar el proyecto, configura la conexión de desarrollo en `.env`, comprueba que tenga clave de aplicación y revisa las migraciones con `php artisan migrate:status`. En una base local nueva, `php artisan migrate` prepara usuarios, sesiones, caché, trabajos y tokens. Si la base ya existe, revisa las migraciones pendientes antes de aplicarlas.

Inicia el servidor con `php artisan serve` y abre `/login`. Usa el correo y la contraseña de una cuenta existente en `users`. Si necesitas crear una cuenta local, usa `php artisan tinker` y `App\Models\User::create([...])` con los campos `name`, `email` y `password`. El modelo aplica el hash al guardar. Usa una contraseña propia y evita compartirla.

Importa `MiPOS.postman_collection.json`, configura `base_url` y las credenciales locales, y ejecuta el login. Postman guarda el token devuelto en la variable de colección. Los tokens vencen en dos horas.

| Método | Ruta | Acceso |
| --- | --- | --- |
| POST | `/api/login` | Correo y contraseña. Máximo seis intentos por minuto. |
| GET | `/api/me` | Token Bearer de Sanctum. |
| POST | `/api/logout` | Token Bearer de Sanctum. Revoca el token de la petición. |

Los endpoints protegidos devuelven 401 cuando falta un token válido. El login devuelve 422 con errores de validación y 429 al superar el límite.

Los futuros modelos de negocio extienden `ModelBase`. Sus migraciones incluyen `created_by`, `updated_by`, `deleted_by`, timestamps y `softDeletes()`. La auditoría usa el usuario autenticado y registra el creador y los últimos responsables. Usa instancias de Eloquent para activar la auditoría. Para borrar o restaurar, recupera la fila dentro de una transacción con `lockForUpdate()`.

Ejecuta `php artisan test` para comprobar la autenticación en SQLite en memoria.

## Productos

En el panel, abre **Productos**. El CRUD usa nombre, descripción, código y unidad de medida. El listado permite buscar por código o nombre, filtrar por fecha de creación y elegir el tamaño de página.

La carpeta **Productos** de Postman usa el token Bearer obtenido en el login. El API está en `/api/productos`. Un usuario autenticado puede usar el módulo desde web o API.

Aplica las migraciones pendientes con `php artisan migrate`. La migración de auditoría amplía la tabla de productos existente. Los productos históricos conservan su autor desconocido y los nuevos reciben su autor del usuario autenticado.

En desarrollo, `php artisan db:seed` crea la cuenta inicial y carga 15 productos de prueba. Para cambiar la cantidad, define `PRODUCTO_SEED_COUNT` antes de ejecutar el comando. Los productos de prueba se identifican por códigos como `DEMO-0001` y se pueden sembrar de nuevo sin duplicarlos.
