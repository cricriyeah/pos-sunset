<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$tables = ['users', 'clientes', 'vendedors', 'trabajador_obras', 'proveedors', 'citas', 'nota_vendedors', 'nota_trabajadors', 'nota_proveedors', 'notas'];

$output = "<?php\n\nnamespace Database\Seeders;\n\nuse Illuminate\Database\Seeder;\nuse Illuminate\Support\Facades\DB;\n\nclass MigracionTotalSeeder extends Seeder\n{\n    public function run()\n    {\n        DB::statement('SET FOREIGN_KEY_CHECKS=0;');\n\n";

foreach ($tables as $table) {
    if (!Schema::hasTable($table)) continue;
    
    $output .= "        // Migrando tabla: $table\n";
    $output .= "        DB::table('$table')->truncate();\n";
    
    $data = DB::table($table)->get()->toArray();
    if (count($data) > 0) {
        foreach (array_chunk($data, 50) as $chunk) {
            $arrayData = array_map(function($item) { return (array)$item; }, $chunk);
            $output .= "        DB::table('$table')->insert(" . var_export($arrayData, true) . ");\n";
        }
    }
    $output .= "\n";
}

$output .= "        DB::statement('SET FOREIGN_KEY_CHECKS=1;');\n    }\n}\n";

file_put_contents(__DIR__ . '/database/seeders/MigracionTotalSeeder.php', $output);

echo "Seeder generado correctamente en database/seeders/MigracionTotalSeeder.php\n";
