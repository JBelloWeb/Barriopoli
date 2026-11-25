@echo off
setlocal
REM ==========================================================
REM  Barriopoli - instalador para Laragon (Windows)
REM  Correr desde la Terminal de Laragon, dentro de la carpeta
REM  del proyecto:  instalar-barriopoli.bat
REM  Importa database\barriopoli_completo.sql (usuarios y
REM  eventos reales). Si no esta, usa database\barriopoli.sql.
REM ==========================================================
cd /d "%~dp0"
if "%BP_DB%"=="" set "BP_DB=barriopoli"

echo.
echo [1/7] Verificando herramientas de Laragon...
for %%T in (php composer mysql npm) do (
  where %%T >nul 2>nul || (echo   FALTA: %%T. Abri la Terminal de Laragon con "Iniciar todo" encendido. & goto :error)
)
php -r "exit(version_compare(PHP_VERSION,'8.3.0','>=')?0:1);" || (echo   Se necesita PHP 8.3 o mayor. Cambialo en Laragon ^> PHP ^> Version. & goto :error)
mysql -uroot -e "SELECT 1" >nul 2>nul || (echo   MySQL no responde. Encendelo con "Iniciar todo" en Laragon. & goto :error)

set "DUMP=database\barriopoli_completo.sql"
if not exist "%DUMP%" set "DUMP=database\barriopoli.sql"
echo   Base a importar: %DUMP%

echo.
echo [2/7] Archivo .env...
if not exist .env (
  copy /y .env.example .env >nul
  powershell -NoProfile -Command "(Get-Content .env) -replace '^APP_URL=.*','APP_URL=http://barriopoli.test' -replace '^DB_DATABASE=.*','DB_DATABASE=%BP_DB%' | Set-Content -Encoding ascii .env"
  echo   .env creado desde .env.example
) else (
  echo   .env ya existe, no se toca
)

echo.
echo [3/7] Dependencias PHP (composer install)...
call composer install --no-interaction || goto :error

echo.
echo [4/7] Base de datos "%BP_DB%"...
mysql -uroot -N -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema='%BP_DB%'" > "%TEMP%\bp_tablas.txt"
set /p TABLAS=<"%TEMP%\bp_tablas.txt"
if not "%TABLAS%"=="0" if not "%TABLAS%"=="" (
  echo   ATENCION: la base "%BP_DB%" ya existe y tiene %TABLAS% tablas.
  choice /m "  Borrarla y reemplazarla con los datos del paquete"
  if errorlevel 2 (echo   Cancelado. No se modifico la base. & goto :error)
)
mysql -uroot -e "DROP DATABASE IF EXISTS %BP_DB%; CREATE DATABASE %BP_DB% CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" || goto :error
mysql -uroot --default-character-set=utf8mb4 %BP_DB% < "%DUMP%" || goto :error
mysql -uroot %BP_DB% -e "SELECT rol AS Rol, COUNT(*) AS Usuarios FROM users GROUP BY rol; SELECT COUNT(*) AS Eventos FROM eventos;"

echo.
echo [5/7] Enlace de imagenes (storage:link)...
if not exist storage\app\public mkdir storage\app\public
php artisan storage:link
php artisan optimize:clear >nul

echo.
echo [6/7] Dependencias JS y compilacion (npm)...
if exist public\hot del public\hot
call npm install || goto :error
call npm run build || goto :error

echo.
echo [7/7] Listo.
echo   1. En Laragon: Menu ^> Apache ^> Recargar (o "Detener" + "Iniciar todo")
echo   2. Abri http://barriopoli.test
echo   Usuarios y contrasenas: los mismos de la PC original (ver datos.txt).
echo.
pause
exit /b 0

:error
echo.
echo *** La instalacion se detuvo. Revisa el mensaje de arriba. ***
pause
exit /b 1
