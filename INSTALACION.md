# Instalar Barriopoli en otra PC (con seeders)

Guía para levantar el proyecto desde cero con datos de demostración. No incluye usuarios ni eventos reales: para eso está `instalar-barriopoli.bat` con el paquete `barriopoli-instalador.zip`.

## Requisitos

| Herramienta | Versión | Nota |
| --- | --- | --- |
| PHP | 8.3 o más | Con las extensiones `pdo_mysql`, `mbstring`, `fileinfo` y `gd` |
| Composer | 2 | |
| MySQL | 8 | MariaDB no: el mapa usa funciones espaciales de MySQL |
| Node.js | 20 o más | Probado con 24 |
| Git | — | |

La forma más simple en Windows es **Laragon**: trae PHP, MySQL y Composer juntos.

## Pasos

```bash
# 1. Clonar
git clone https://github.com/JBelloWeb/Barriopoli.git barriopoli
cd barriopoli

# 2. Dependencias de PHP
composer install

# 3. Configuración
cp .env.example .env          # en PowerShell: copy .env.example .env
```

En el `.env` revisá:

- `DB_DATABASE`, `DB_USERNAME` y `DB_PASSWORD`, según tu MySQL (en Laragon: `root` sin contraseña).
- `MODERADOR_PASSWORD`: ponele una contraseña. Sin ella no se crea el moderador principal.
- `APP_URL`: `http://barriopoli.test` en Laragon, o `http://127.0.0.1:8000` con `php artisan serve`.

```bash
# 4. Crear la base
mysql -u root -e "CREATE DATABASE barriopoli CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"

# 5. Tablas y datos base: 48 barrios, categorías, moderador y usuario de prueba
php artisan migrate --seed

# 6. Datos de demostración: cuentas demo y eventos en varios barrios
php artisan db:seed --class=DemoSeeder

# 7. Imágenes subidas
php artisan storage:link

# 8. Front
npm install
npm run build
```

Para abrirla: en Laragon, **Menú → Recargar** y entrá a `http://barriopoli.test`. Sin Laragon: `php artisan serve` y entrá a `http://127.0.0.1:8000`.

### Blog del barrio (opcional)

El contenido del blog no está en el repo (`database/seeders/blog/` está en `.gitignore`). Para cargarlo:

1. Copiá cada carpeta de barrio a `database/seeders/blog/{slug-del-barrio}/`, por ejemplo `database/seeders/blog/villa-del-parque/`, con su `articulos.json`, su `fotos.json` si tiene, y las imágenes.
2. Corré `php artisan db:seed --class=BlogSeeder`.

Si un artículo ya existe con el mismo título, el seeder lo saltea, así que se puede correr más de una vez.

## Cuentas

Todas las cuentas demo usan la contraseña `password`.

| Rol | Email | Contraseña |
| --- | --- | --- |
| Moderador principal | el de `MODERADOR_EMAIL` | la de `MODERADOR_PASSWORD` |
| Moderador demo | `moderador@demo.barriopoli.test` | `password` |
| Emprendedor | `teatro@demo.barriopoli.test` (Teatro del Pasaje) | `password` |
| Emprendedor | `feria@demo.barriopoli.test` (Feria Jacarandá) | `password` |
| Vecina | `vecina@demo.barriopoli.test` (Mi barrio: Palermo) | `password` |

## Problemas comunes

- **`could not find driver`:** al PHP le falta `pdo_mysql`. En Laragon usá su PHP, no otro que esté en el PATH.
- **`DemoSeeder solo corre en local`:** poné `APP_ENV=local` en el `.env`.
- **El mapa no muestra barrios:** faltó el paso 5. Revisá que `php artisan migrate --seed` haya terminado sin errores.
- **Las imágenes no cargan:** faltó `php artisan storage:link`.
- **Empezar de cero:** `php artisan migrate:fresh --seed` y después el `DemoSeeder`. **Borra todos los datos de la base.**
