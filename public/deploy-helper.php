<?php

/**
 * DEPLOY HELPER - SUNSET POS
 * 
 * Este script permite ejecutar comandos de Artisan desde el navegador.
 * Útil para servidores compartidos como HostGator sin acceso SSH.
 * 
 * SEGURIDAD: ELIMINAR ESTE ARCHIVO DESPUÉS DE USAR.
 */

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$action = $_GET['action'] ?? 'list';
$password = $_GET['pw'] ?? '';

// Contraseña simple para evitar ejecuciones accidentales (puedes cambiarla)
$secret = 'sunset2024';

echo "<h1>Sunset POS - Deploy Helper</h1>";

if ($password !== $secret) {
    echo "<p style='color:red'>Error: Contraseña incorrecta (?pw=X)</p>";
    exit;
}

try {
    switch ($action) {
        case 'migrate':
            echo "<h2>Ejecutando Migraciones...</h2>";
            Artisan::call('migrate', ['--force' => true]);
            echo "<pre>" . Artisan::output() . "</pre>";
            break;

        case 'link':
            echo "<h2>Creando Symlink de Almacenamiento...</h2>";
            Artisan::call('storage:link');
            echo "<pre>" . Artisan::output() . "</pre>";
            break;

        case 'seed':
            echo "<h2>Migrando Datos Locales (Seed)...</h2>";
            Artisan::call('db:seed', ['--class' => 'Database\Seeders\MigracionTotalSeeder', '--force' => true]);
            echo "<pre>" . Artisan::output() . "</pre>";
            break;

        case 'clear':
            echo "<h2>Limpiando Caché...</h2>";
            Artisan::call('config:clear');
            Artisan::call('cache:clear');
            Artisan::call('view:clear');
            echo "<pre>" . Artisan::output() . "</pre>";
            break;

        case 'optimize':
            echo "<h2>Optimizando...</h2>";
            Artisan::call('optimize');
            echo "<pre>" . Artisan::output() . "</pre>";
            break;

        default:
            echo "<h2>Acciones Disponibles:</h2>";
            echo "<ul>";
            echo "<li><a href='?action=migrate&pw=$secret'>Ejecutar Migraciones (migrate --force)</a></li>";
            echo "<li><a href='?action=seed&pw=$secret'>MIGRAR DATOS (db:seed)</a></li>";
            echo "<li><a href='?action=link&pw=$secret'>Vincular Almacenamiento (storage:link)</a></li>";
            echo "<li><a href='?action=optimize&pw=$secret'>Optimizar Sistema</a></li>";
            echo "<li><a href='?action=clear&pw=$secret'>Limpiar Cachés</a></li>";
            echo "</ul>";
            break;
    }
} catch (\Exception $e) {
    echo "<h3 style='color:red'>Error durante la ejecución:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    Log::error("Deploy Helper Error: " . $e->getMessage());
}
