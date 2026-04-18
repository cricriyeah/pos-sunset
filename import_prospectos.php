<?php

use App\Models\Cliente;
use App\Models\Nota;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$prospectos = [
    ['telefono' => '6462406642', 'estado_contacto' => 'NO CONTESTA', 'ciudad' => 'ENSENADA'],
    ['telefono' => '6121617466', 'nombre' => 'ISABEL VILLALOBOS', 'estado_contacto' => 'SI', 'comentario' => 'LA INF ES PARA UN AMIGO DE ELLA. YA QUE TIENE UN TERRENO PERO NO CUENTA CON SERVICIOS DE LUZ Y AGUA'],
    ['telefono' => '6241133129', 'estado_contacto' => 'NO CONTESTA', 'ciudad' => 'LOS CABOS'],
    ['telefono' => '6243553219', 'estado_contacto' => 'NO CONTESTA', 'ciudad' => 'LA PAZ'],
    ['telefono' => '5527194216', 'estado_contacto' => 'NO CONTESTA'],
    ['telefono' => '6243557858', 'estado_contacto' => 'NO CONTESTA'],
    ['telefono' => '6241591609', 'estado_contacto' => 'NO CONTESTA'],
    ['telefono' => '6121972528', 'estado_contacto' => 'NO CONTESTA'],
    ['telefono' => '5527123161', 'estado_contacto' => 'SI', 'ciudad' => 'LOS CABOS', 'comentario' => 'ES PROFESOR, INTERESADO PERO NO PUDO ATENDER BIEN LA LLAMADA PORQUE ESTABA TRABAJANDO.'],
    ['telefono' => '5527123161', 'estado_contacto' => 'SI', 'comentario' => 'YA NO ESTA INTERESADO'],
    ['telefono' => '6121544008', 'estado_contacto' => 'SI', 'comentario' => 'YA NO ESTA INTERESADO'],
    ['telefono' => '5564893720', 'estado_contacto' => 'NO CONTESTA'],
    ['telefono' => '6241299602', 'estado_contacto' => 'SI', 'comentario' => 'SUENA MUY INTERESADA PERO ESTABA OCUPADA Y PIDIO QUE LE ENVIARA LA INF Y DEPUES LE LLAMARA'],
    ['telefono' => '6642221912', 'estado_contacto' => 'NO CONTESTA'],
    ['telefono' => '6241576371', 'estado_contacto' => 'SI', 'comentario' => 'OCUPADO, LLAMAR ENTRE 9 Y 1 PM'],
    ['telefono' => '6242195166', 'estado_contacto' => 'SI', 'comentario' => 'SI LE INTERESA PERO SU ESPOSO ESTA HOSPITALIZADO Y AHORITA NO PUEDE TOMAR NINGUNA DECISIÓN, PREFIERE RECEIBIR SOLO LA INF'],
    ['telefono' => '6241573740', 'estado_contacto' => 'SI', 'comentario' => 'LLAMAR DESPUES DE LAS 9'],
    ['telefono' => '17602122300', 'estado_contacto' => 'NO CONTESTA'],
    ['telefono' => '6121689740'],
    ['telefono' => '6151118902', 'estado_contacto' => 'NO CONTESTA'],
    ['telefono' => '6121403570', 'estado_contacto' => 'SI', 'comentario' => 'QUEDO DE REGRESARME LA LLAMADA'],
    ['telefono' => '3339722745', 'estado_contacto' => 'NO CONTESTA'],
    ['telefono' => '622539686', 'estado_contacto' => 'NO CONTESTA'],
    ['telefono' => '6151066321', 'estado_contacto' => 'NO CONTESTA'],
    ['telefono' => '6241827541'],
    ['telefono' => '6241418021'],
    ['telefono' => '6241781152', 'estado_contacto' => 'NO CONTESTA'],
    ['telefono' => '6242342461', 'estado_contacto' => 'NO CONTESTA'],
    ['telefono' => '6121548242', 'estado_contacto' => 'NO CONTESTA'],
    ['telefono' => '6121513463', 'estado_contacto' => 'NO CONTESTA'],
    ['telefono' => '6121377306', 'estado_contacto' => 'NO CONTESTA'],
    ['telefono' => '6861481074', 'estado_contacto' => 'SI', 'comentario' => 'VIVE EN USA , EL ES DE MEXICALI Y 2 MESES QUIERE COMPRAR UNO DE 40 PIES'],
    ['telefono' => '5580701858', 'nombre' => 'HECTOR CACH', 'estado_contacto' => 'SI', 'comentario' => 'DICE QUE ESTA MUY INTERESADO PERO YA ESTABA A PUNTO DE DORMIR Y LE MANDE LA INF.'],
    ['telefono' => '6122288006', 'estado_contacto' => 'NO'],
    ['telefono' => '6647666162', 'estado_contacto' => 'NO'],
    ['telefono' => '6461955675', 'estado_contacto' => 'NO'],
    ['telefono' => '6243150402', 'estado_contacto' => 'NO'],
    ['telefono' => '6243588111', 'estado_contacto' => 'NO'],
    ['telefono' => '9211399153', 'estado_contacto' => 'NO'],
    ['telefono' => '6121180125', 'estado_contacto' => 'NO'],
    ['telefono' => '6241769630', 'estado_contacto' => 'NO'],
];

$count = 0;
foreach ($prospectos as $data) {
    $cliente = Cliente::create([
        'nombre' => $data['nombre'] ?? null,
        'telefono' => $data['telefono'],
        'ciudad' => $data['ciudad'] ?? null,
        'estado' => 'prospecto',
        'comentarios' => $data['comentario'] ?? null,
    ]);

    // Crear nota inicial con el estado de contacto y comentario
    $notaText = "Estado inicial: " . ($data['estado_contacto'] ?? 'Desconocido');
    if (isset($data['comentario'])) {
        $notaText .= ". " . $data['comentario'];
    }

    $cliente->notas()->create([
        'contenido' => $notaText,
    ]);

    $count++;
}

echo "Se han importado $count registros de prospectos con sus notas correspondientes.\n";
