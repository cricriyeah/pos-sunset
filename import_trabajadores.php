<?php

use App\Models\TrabajadorObra;
use App\Models\NotaTrabajador;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$trabajadores = [
    ['telefono' => '6131182606'],
    ['telefono' => '6121528860'],
    ['telefono' => '6121056733'],
    ['telefono' => '8129139140'],
    ['telefono' => '6122122467'],
    ['telefono' => '6121111713'],
    ['telefono' => '6122320206'],
    ['telefono' => '6121687622'],
    ['telefono' => '6122030379'],
    ['telefono' => '6241080980'],
    ['telefono' => '6121373050'],
    ['telefono' => '6121363815'],
    ['telefono' => '6121539048'],
    ['telefono' => '6122129606'],
    ['telefono' => '6121562594'],
    ['telefono' => '6122892742'],
    ['telefono' => '6121686793'],
    ['telefono' => '6123480443'],
    ['telefono' => '6121987042'],
    ['telefono' => '6121078544'],
    ['telefono' => '6121315351'],
    ['telefono' => '9241493313', 'nombre' => 'NOE', 'contactado' => 'SI'],
];

$count = 0;
foreach ($trabajadores as $data) {
    if (!TrabajadorObra::where('telefono', $data['telefono'])->exists()) {
        $trabajador = TrabajadorObra::create([
            'nombre' => $data['nombre'] ?? null,
            'oficio' => null,
            'telefono' => $data['telefono'],
            'estado' => 'candidato',
        ]);

        $statusContact = isset($data['contactado']) ? "Fue contactado (SI)" : "Estado de contacto inicial pendiente.";
        
        $trabajador->notas()->create([
            'contenido' => "Registro inicial desde lista. $statusContact",
        ]);

        $count++;
    }
}

echo "Se han importado $count nuevos trabajadores/candidatos.\n";
