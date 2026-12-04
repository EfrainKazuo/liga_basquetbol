# Liga de Básquetbol

Aplicación web para gestionar una liga de básquetbol: equipos, jugadores, partidos y estadísticas. Desarrollada con Laravel y MySQL.

## Requisitos

- PHP 8.2 o superior
- Composer
- MySQL o MariaDB (por ejemplo, con XAMPP)

## Instalación

```bash
git clone https://github.com/EfrainKazuo/liga_basquetbol.git
cd liga_basquetbol
composer install
cp .env.example .env
php artisan key:generate
```

Crea una base de datos llamada `liga_basquetbol` en MySQL y revisa que `.env` tenga los datos de conexión correctos. Luego:

```bash
php artisan migrate --seed
php artisan serve
```

Abre `http://127.0.0.1:8000`.

## Usuario de prueba

- Correo: `admin@liga.test`
- Contraseña: `password123`

## Módulos

- Registro e inicio de sesión
- Gestión de equipos
- Gestión de jugadores por equipo
- Registro y control de partidos
- Tabla de posiciones y dashboard con estadísticas

Documentación técnica: [doc/practica_liga.md](doc/practica_liga.md)