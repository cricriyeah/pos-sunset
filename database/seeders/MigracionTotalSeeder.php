<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MigracionTotalSeeder extends Seeder
{
    public function run()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Migrando tabla: users
        DB::table('users')->truncate();
        DB::table('users')->insert(array (
  0 => 
  array (
    'id' => 1,
    'name' => 'Test User',
    'email' => 'test@example.com',
    'email_verified_at' => '2026-04-16 19:35:17',
    'password' => '$2y$12$Zzxy4TECby2Ye7DOBTVTjOkcMaeLoYw6Xkz/5F6Q0znJFCIHFW8Su',
    'remember_token' => 'v4IOIfLL3m',
    'created_at' => '2026-04-16 19:35:17',
    'updated_at' => '2026-04-16 19:35:17',
  ),
  1 => 
  array (
    'id' => 2,
    'name' => 'Cristofer Jimenez Fernandez',
    'email' => 'cristofer.jimenezf@gmail.com',
    'email_verified_at' => NULL,
    'password' => '$2y$12$CEiwlYuNW0mmAsZFkkm2z.8hvjxre6ppE9/IEyF0b.axY.sATW1nC',
    'remember_token' => NULL,
    'created_at' => '2026-04-16 19:38:56',
    'updated_at' => '2026-04-16 19:38:56',
  ),
  2 => 
  array (
    'id' => 3,
    'name' => 'Subagent',
    'email' => 'subagent@example.com',
    'email_verified_at' => NULL,
    'password' => '$2y$12$grc2ctlQROMOMayyQKMSRuBA3bp2X0ZH42dxHVsDjApedHqdP5F0.',
    'remember_token' => NULL,
    'created_at' => '2026-04-16 20:06:38',
    'updated_at' => '2026-04-16 20:06:38',
  ),
  3 => 
  array (
    'id' => 4,
    'name' => 'Eric Salinas',
    'email' => 'ericsalinas@sunsetbcs.com',
    'email_verified_at' => NULL,
    'password' => '$2y$12$SoX0OfQRvCq4CBLhcRDuVuZuK4eYdH2jNWpJ3oOBMTi83/hUDmu2G',
    'remember_token' => NULL,
    'created_at' => '2026-04-16 22:26:55',
    'updated_at' => '2026-04-16 22:26:55',
  ),
  4 => 
  array (
    'id' => 5,
    'name' => 'Karen Olivas',
    'email' => 'karenolivas@sunsetbcs.com',
    'email_verified_at' => NULL,
    'password' => '$2y$12$9FUndRSsgo1Sn4qqNDFa6.gyXSRLKYCLrSHsAxs12HfYMdR8V4uvi',
    'remember_token' => NULL,
    'created_at' => '2026-04-16 22:26:55',
    'updated_at' => '2026-04-16 22:26:55',
  ),
  5 => 
  array (
    'id' => 6,
    'name' => 'Isaias Osuna',
    'email' => 'isaiasozuna@sunsetbcs.com',
    'email_verified_at' => NULL,
    'password' => '$2y$12$1pFr.CI1O31lCRJwqtZvu.OKPE0KcmkxewtjiydE7HWxxLa9COzeO',
    'remember_token' => NULL,
    'created_at' => '2026-04-16 22:26:55',
    'updated_at' => '2026-04-16 22:26:55',
  ),
));

        // Migrando tabla: clientes
        DB::table('clientes')->truncate();
        DB::table('clientes')->insert(array (
  0 => 
  array (
    'id' => 2,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6462406642',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => 'ENSENADA',
    'comentarios' => NULL,
  ),
  1 => 
  array (
    'id' => 3,
    'nombre' => 'ISABEL VILLALOBOS',
    'correo' => NULL,
    'telefono' => '6121617466',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => 'LA INF ES PARA UN AMIGO DE ELLA. YA QUE TIENE UN TERRENO PERO NO CUENTA CON SERVICIOS DE LUZ Y AGUA',
  ),
  2 => 
  array (
    'id' => 4,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6241133129',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => 'LOS CABOS',
    'comentarios' => NULL,
  ),
  3 => 
  array (
    'id' => 5,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6243553219',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => 'LA PAZ',
    'comentarios' => NULL,
  ),
  4 => 
  array (
    'id' => 6,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '5527194216',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  5 => 
  array (
    'id' => 7,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6243557858',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  6 => 
  array (
    'id' => 8,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6241591609',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  7 => 
  array (
    'id' => 9,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6121972528',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  8 => 
  array (
    'id' => 10,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '5527123161',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => 'LOS CABOS',
    'comentarios' => 'ES PROFESOR, INTERESADO PERO NO PUDO ATENDER BIEN LA LLAMADA PORQUE ESTABA TRABAJANDO.',
  ),
  9 => 
  array (
    'id' => 11,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '5527123161',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => 'YA NO ESTA INTERESADO',
  ),
  10 => 
  array (
    'id' => 12,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6121544008',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => 'YA NO ESTA INTERESADO',
  ),
  11 => 
  array (
    'id' => 13,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '5564893720',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  12 => 
  array (
    'id' => 14,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6241299602',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => 'SUENA MUY INTERESADA PERO ESTABA OCUPADA Y PIDIO QUE LE ENVIARA LA INF Y DEPUES LE LLAMARA',
  ),
  13 => 
  array (
    'id' => 15,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6642221912',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  14 => 
  array (
    'id' => 16,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6241576371',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => 'OCUPADO, LLAMAR ENTRE 9 Y 1 PM',
  ),
  15 => 
  array (
    'id' => 17,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6242195166',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => 'SI LE INTERESA PERO SU ESPOSO ESTA HOSPITALIZADO Y AHORITA NO PUEDE TOMAR NINGUNA DECISIÓN, PREFIERE RECEIBIR SOLO LA INF',
  ),
  16 => 
  array (
    'id' => 18,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6241573740',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => 'LLAMAR DESPUES DE LAS 9',
  ),
  17 => 
  array (
    'id' => 19,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '17602122300',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  18 => 
  array (
    'id' => 20,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6121689740',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  19 => 
  array (
    'id' => 21,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6151118902',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  20 => 
  array (
    'id' => 22,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6121403570',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => 'QUEDO DE REGRESARME LA LLAMADA',
  ),
  21 => 
  array (
    'id' => 23,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '3339722745',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  22 => 
  array (
    'id' => 24,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '622539686',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  23 => 
  array (
    'id' => 25,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6151066321',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  24 => 
  array (
    'id' => 26,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6241827541',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  25 => 
  array (
    'id' => 27,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6241418021',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  26 => 
  array (
    'id' => 28,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6241781152',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  27 => 
  array (
    'id' => 29,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6242342461',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  28 => 
  array (
    'id' => 30,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6121548242',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  29 => 
  array (
    'id' => 31,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6121513463',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  30 => 
  array (
    'id' => 32,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6121377306',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  31 => 
  array (
    'id' => 33,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6861481074',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
    'ciudad' => NULL,
    'comentarios' => 'VIVE EN USA , EL ES DE MEXICALI Y 2 MESES QUIERE COMPRAR UNO DE 40 PIES',
  ),
  32 => 
  array (
    'id' => 34,
    'nombre' => 'HECTOR CACH',
    'correo' => NULL,
    'telefono' => '5580701858',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:07',
    'updated_at' => '2026-04-17 18:15:07',
    'ciudad' => NULL,
    'comentarios' => 'DICE QUE ESTA MUY INTERESADO PERO YA ESTABA A PUNTO DE DORMIR Y LE MANDE LA INF.',
  ),
  33 => 
  array (
    'id' => 35,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6122288006',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:07',
    'updated_at' => '2026-04-17 18:15:07',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  34 => 
  array (
    'id' => 36,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6647666162',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:07',
    'updated_at' => '2026-04-17 18:15:07',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  35 => 
  array (
    'id' => 37,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6461955675',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:07',
    'updated_at' => '2026-04-17 18:15:07',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  36 => 
  array (
    'id' => 38,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6243150402',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:07',
    'updated_at' => '2026-04-17 18:15:07',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  37 => 
  array (
    'id' => 39,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6243588111',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:07',
    'updated_at' => '2026-04-17 18:15:07',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  38 => 
  array (
    'id' => 40,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '9211399153',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:07',
    'updated_at' => '2026-04-17 18:15:07',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  39 => 
  array (
    'id' => 41,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6121180125',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:07',
    'updated_at' => '2026-04-17 18:15:07',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
  40 => 
  array (
    'id' => 42,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6241769630',
    'estado' => 'prospecto',
    'created_at' => '2026-04-17 18:15:07',
    'updated_at' => '2026-04-17 18:15:07',
    'ciudad' => NULL,
    'comentarios' => NULL,
  ),
));

        // Migrando tabla: vendedors
        DB::table('vendedors')->truncate();
        DB::table('vendedors')->insert(array (
  0 => 
  array (
    'id' => 2,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6121315737',
    'codigo_vendedor' => 'V737',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  1 => 
  array (
    'id' => 3,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6121497935',
    'codigo_vendedor' => 'V935',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  2 => 
  array (
    'id' => 4,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6122335635',
    'codigo_vendedor' => 'V635',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  3 => 
  array (
    'id' => 5,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6122010914',
    'codigo_vendedor' => 'V914',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  4 => 
  array (
    'id' => 6,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6122212910',
    'codigo_vendedor' => 'V910',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  5 => 
  array (
    'id' => 7,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6131295099',
    'codigo_vendedor' => 'V099',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  6 => 
  array (
    'id' => 8,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6242138224',
    'codigo_vendedor' => 'V224',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  7 => 
  array (
    'id' => 9,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6241911676',
    'codigo_vendedor' => 'V676',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  8 => 
  array (
    'id' => 10,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6121686345',
    'codigo_vendedor' => 'V345',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  9 => 
  array (
    'id' => 11,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6241253189',
    'codigo_vendedor' => 'V189',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  10 => 
  array (
    'id' => 12,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6121400900',
    'codigo_vendedor' => 'V900',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  11 => 
  array (
    'id' => 13,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '3125540604',
    'codigo_vendedor' => 'V604',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  12 => 
  array (
    'id' => 14,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6241779006',
    'codigo_vendedor' => 'V006',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  13 => 
  array (
    'id' => 15,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6122307961',
    'codigo_vendedor' => 'V961',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  14 => 
  array (
    'id' => 16,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6242111120',
    'codigo_vendedor' => 'V120',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  15 => 
  array (
    'id' => 17,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6122291090',
    'codigo_vendedor' => 'V090',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  16 => 
  array (
    'id' => 18,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6243512495',
    'codigo_vendedor' => 'V495',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  17 => 
  array (
    'id' => 19,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6121981728',
    'codigo_vendedor' => 'V728',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  18 => 
  array (
    'id' => 20,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6242133000',
    'codigo_vendedor' => 'V000',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  19 => 
  array (
    'id' => 21,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6122914719',
    'codigo_vendedor' => 'V719',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  20 => 
  array (
    'id' => 22,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6121595067',
    'codigo_vendedor' => 'V067',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  21 => 
  array (
    'id' => 23,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6122370516',
    'codigo_vendedor' => 'V516',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  22 => 
  array (
    'id' => 24,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6121112527',
    'codigo_vendedor' => 'V527',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  23 => 
  array (
    'id' => 25,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6131084550',
    'codigo_vendedor' => 'V550',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  24 => 
  array (
    'id' => 26,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6131110269',
    'codigo_vendedor' => 'V269',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  25 => 
  array (
    'id' => 27,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6121579857',
    'codigo_vendedor' => 'V857',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  26 => 
  array (
    'id' => 28,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6242265379',
    'codigo_vendedor' => 'V379',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  27 => 
  array (
    'id' => 29,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6122315187',
    'codigo_vendedor' => 'V187',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
  28 => 
  array (
    'id' => 30,
    'nombre' => NULL,
    'correo' => NULL,
    'telefono' => '6242271376',
    'codigo_vendedor' => 'V376',
    'estado' => 'postulante',
    'created_at' => '2026-04-17 18:07:13',
    'updated_at' => '2026-04-17 18:07:13',
  ),
));

        // Migrando tabla: trabajador_obras
        DB::table('trabajador_obras')->truncate();
        DB::table('trabajador_obras')->insert(array (
  0 => 
  array (
    'id' => 1,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '6131182606',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  1 => 
  array (
    'id' => 2,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '6121528860',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  2 => 
  array (
    'id' => 3,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '6121056733',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  3 => 
  array (
    'id' => 4,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '8129139140',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  4 => 
  array (
    'id' => 5,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '6122122467',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  5 => 
  array (
    'id' => 6,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '6121111713',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  6 => 
  array (
    'id' => 7,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '6122320206',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  7 => 
  array (
    'id' => 8,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '6121687622',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  8 => 
  array (
    'id' => 9,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '6122030379',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  9 => 
  array (
    'id' => 10,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '6241080980',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  10 => 
  array (
    'id' => 11,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '6121373050',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  11 => 
  array (
    'id' => 12,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '6121363815',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  12 => 
  array (
    'id' => 13,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '6121539048',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  13 => 
  array (
    'id' => 14,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '6122129606',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  14 => 
  array (
    'id' => 15,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '6121562594',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  15 => 
  array (
    'id' => 16,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '6122892742',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  16 => 
  array (
    'id' => 17,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '6121686793',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  17 => 
  array (
    'id' => 18,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '6123480443',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  18 => 
  array (
    'id' => 19,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '6121987042',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  19 => 
  array (
    'id' => 20,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '6121078544',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  20 => 
  array (
    'id' => 21,
    'nombre' => NULL,
    'oficio' => NULL,
    'telefono' => '6121315351',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  21 => 
  array (
    'id' => 22,
    'nombre' => 'NOE',
    'oficio' => NULL,
    'telefono' => '9241493313',
    'estado' => 'candidato',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
));

        // Migrando tabla: proveedors
        DB::table('proveedors')->truncate();

        // Migrando tabla: citas
        DB::table('citas')->truncate();

        // Migrando tabla: nota_vendedors
        DB::table('nota_vendedors')->truncate();

        // Migrando tabla: nota_trabajadors
        DB::table('nota_trabajadors')->truncate();
        DB::table('nota_trabajadors')->insert(array (
  0 => 
  array (
    'id' => 1,
    'trabajador_obra_id' => 1,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  1 => 
  array (
    'id' => 2,
    'trabajador_obra_id' => 2,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  2 => 
  array (
    'id' => 3,
    'trabajador_obra_id' => 3,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  3 => 
  array (
    'id' => 4,
    'trabajador_obra_id' => 4,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  4 => 
  array (
    'id' => 5,
    'trabajador_obra_id' => 5,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  5 => 
  array (
    'id' => 6,
    'trabajador_obra_id' => 6,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  6 => 
  array (
    'id' => 7,
    'trabajador_obra_id' => 7,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  7 => 
  array (
    'id' => 8,
    'trabajador_obra_id' => 8,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  8 => 
  array (
    'id' => 9,
    'trabajador_obra_id' => 9,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  9 => 
  array (
    'id' => 10,
    'trabajador_obra_id' => 10,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  10 => 
  array (
    'id' => 11,
    'trabajador_obra_id' => 11,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  11 => 
  array (
    'id' => 12,
    'trabajador_obra_id' => 12,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  12 => 
  array (
    'id' => 13,
    'trabajador_obra_id' => 13,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  13 => 
  array (
    'id' => 14,
    'trabajador_obra_id' => 14,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  14 => 
  array (
    'id' => 15,
    'trabajador_obra_id' => 15,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  15 => 
  array (
    'id' => 16,
    'trabajador_obra_id' => 16,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  16 => 
  array (
    'id' => 17,
    'trabajador_obra_id' => 17,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  17 => 
  array (
    'id' => 18,
    'trabajador_obra_id' => 18,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  18 => 
  array (
    'id' => 19,
    'trabajador_obra_id' => 19,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  19 => 
  array (
    'id' => 20,
    'trabajador_obra_id' => 20,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  20 => 
  array (
    'id' => 21,
    'trabajador_obra_id' => 21,
    'contenido' => 'Registro inicial desde lista. Estado de contacto inicial pendiente.',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
  21 => 
  array (
    'id' => 22,
    'trabajador_obra_id' => 22,
    'contenido' => 'Registro inicial desde lista. Fue contactado (SI)',
    'created_at' => '2026-04-17 18:21:36',
    'updated_at' => '2026-04-17 18:21:36',
  ),
));

        // Migrando tabla: nota_proveedors
        DB::table('nota_proveedors')->truncate();

        // Migrando tabla: notas
        DB::table('notas')->truncate();
        DB::table('notas')->insert(array (
  0 => 
  array (
    'id' => 2,
    'cliente_id' => 2,
    'contenido' => 'Estado inicial: NO CONTESTA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  1 => 
  array (
    'id' => 3,
    'cliente_id' => 3,
    'contenido' => 'Estado inicial: SI. LA INF ES PARA UN AMIGO DE ELLA. YA QUE TIENE UN TERRENO PERO NO CUENTA CON SERVICIOS DE LUZ Y AGUA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  2 => 
  array (
    'id' => 4,
    'cliente_id' => 4,
    'contenido' => 'Estado inicial: NO CONTESTA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  3 => 
  array (
    'id' => 5,
    'cliente_id' => 5,
    'contenido' => 'Estado inicial: NO CONTESTA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  4 => 
  array (
    'id' => 6,
    'cliente_id' => 6,
    'contenido' => 'Estado inicial: NO CONTESTA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  5 => 
  array (
    'id' => 7,
    'cliente_id' => 7,
    'contenido' => 'Estado inicial: NO CONTESTA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  6 => 
  array (
    'id' => 8,
    'cliente_id' => 8,
    'contenido' => 'Estado inicial: NO CONTESTA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  7 => 
  array (
    'id' => 9,
    'cliente_id' => 9,
    'contenido' => 'Estado inicial: NO CONTESTA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  8 => 
  array (
    'id' => 10,
    'cliente_id' => 10,
    'contenido' => 'Estado inicial: SI. ES PROFESOR, INTERESADO PERO NO PUDO ATENDER BIEN LA LLAMADA PORQUE ESTABA TRABAJANDO.',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  9 => 
  array (
    'id' => 11,
    'cliente_id' => 11,
    'contenido' => 'Estado inicial: SI. YA NO ESTA INTERESADO',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  10 => 
  array (
    'id' => 12,
    'cliente_id' => 12,
    'contenido' => 'Estado inicial: SI. YA NO ESTA INTERESADO',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  11 => 
  array (
    'id' => 13,
    'cliente_id' => 13,
    'contenido' => 'Estado inicial: NO CONTESTA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  12 => 
  array (
    'id' => 14,
    'cliente_id' => 14,
    'contenido' => 'Estado inicial: SI. SUENA MUY INTERESADA PERO ESTABA OCUPADA Y PIDIO QUE LE ENVIARA LA INF Y DEPUES LE LLAMARA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  13 => 
  array (
    'id' => 15,
    'cliente_id' => 15,
    'contenido' => 'Estado inicial: NO CONTESTA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  14 => 
  array (
    'id' => 16,
    'cliente_id' => 16,
    'contenido' => 'Estado inicial: SI. OCUPADO, LLAMAR ENTRE 9 Y 1 PM',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  15 => 
  array (
    'id' => 17,
    'cliente_id' => 17,
    'contenido' => 'Estado inicial: SI. SI LE INTERESA PERO SU ESPOSO ESTA HOSPITALIZADO Y AHORITA NO PUEDE TOMAR NINGUNA DECISIÓN, PREFIERE RECEIBIR SOLO LA INF',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  16 => 
  array (
    'id' => 18,
    'cliente_id' => 18,
    'contenido' => 'Estado inicial: SI. LLAMAR DESPUES DE LAS 9',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  17 => 
  array (
    'id' => 19,
    'cliente_id' => 19,
    'contenido' => 'Estado inicial: NO CONTESTA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  18 => 
  array (
    'id' => 20,
    'cliente_id' => 20,
    'contenido' => 'Estado inicial: Desconocido',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  19 => 
  array (
    'id' => 21,
    'cliente_id' => 21,
    'contenido' => 'Estado inicial: NO CONTESTA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  20 => 
  array (
    'id' => 22,
    'cliente_id' => 22,
    'contenido' => 'Estado inicial: SI. QUEDO DE REGRESARME LA LLAMADA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  21 => 
  array (
    'id' => 23,
    'cliente_id' => 23,
    'contenido' => 'Estado inicial: NO CONTESTA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  22 => 
  array (
    'id' => 24,
    'cliente_id' => 24,
    'contenido' => 'Estado inicial: NO CONTESTA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  23 => 
  array (
    'id' => 25,
    'cliente_id' => 25,
    'contenido' => 'Estado inicial: NO CONTESTA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  24 => 
  array (
    'id' => 26,
    'cliente_id' => 26,
    'contenido' => 'Estado inicial: Desconocido',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  25 => 
  array (
    'id' => 27,
    'cliente_id' => 27,
    'contenido' => 'Estado inicial: Desconocido',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  26 => 
  array (
    'id' => 28,
    'cliente_id' => 28,
    'contenido' => 'Estado inicial: NO CONTESTA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  27 => 
  array (
    'id' => 29,
    'cliente_id' => 29,
    'contenido' => 'Estado inicial: NO CONTESTA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  28 => 
  array (
    'id' => 30,
    'cliente_id' => 30,
    'contenido' => 'Estado inicial: NO CONTESTA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  29 => 
  array (
    'id' => 31,
    'cliente_id' => 31,
    'contenido' => 'Estado inicial: NO CONTESTA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  30 => 
  array (
    'id' => 32,
    'cliente_id' => 32,
    'contenido' => 'Estado inicial: NO CONTESTA',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  31 => 
  array (
    'id' => 33,
    'cliente_id' => 33,
    'contenido' => 'Estado inicial: SI. VIVE EN USA , EL ES DE MEXICALI Y 2 MESES QUIERE COMPRAR UNO DE 40 PIES',
    'created_at' => '2026-04-17 18:15:06',
    'updated_at' => '2026-04-17 18:15:06',
  ),
  32 => 
  array (
    'id' => 34,
    'cliente_id' => 34,
    'contenido' => 'Estado inicial: SI. DICE QUE ESTA MUY INTERESADO PERO YA ESTABA A PUNTO DE DORMIR Y LE MANDE LA INF.',
    'created_at' => '2026-04-17 18:15:07',
    'updated_at' => '2026-04-17 18:15:07',
  ),
  33 => 
  array (
    'id' => 35,
    'cliente_id' => 35,
    'contenido' => 'Estado inicial: NO',
    'created_at' => '2026-04-17 18:15:07',
    'updated_at' => '2026-04-17 18:15:07',
  ),
  34 => 
  array (
    'id' => 36,
    'cliente_id' => 36,
    'contenido' => 'Estado inicial: NO',
    'created_at' => '2026-04-17 18:15:07',
    'updated_at' => '2026-04-17 18:15:07',
  ),
  35 => 
  array (
    'id' => 37,
    'cliente_id' => 37,
    'contenido' => 'Estado inicial: NO',
    'created_at' => '2026-04-17 18:15:07',
    'updated_at' => '2026-04-17 18:15:07',
  ),
  36 => 
  array (
    'id' => 38,
    'cliente_id' => 38,
    'contenido' => 'Estado inicial: NO',
    'created_at' => '2026-04-17 18:15:07',
    'updated_at' => '2026-04-17 18:15:07',
  ),
  37 => 
  array (
    'id' => 39,
    'cliente_id' => 39,
    'contenido' => 'Estado inicial: NO',
    'created_at' => '2026-04-17 18:15:07',
    'updated_at' => '2026-04-17 18:15:07',
  ),
  38 => 
  array (
    'id' => 40,
    'cliente_id' => 40,
    'contenido' => 'Estado inicial: NO',
    'created_at' => '2026-04-17 18:15:07',
    'updated_at' => '2026-04-17 18:15:07',
  ),
  39 => 
  array (
    'id' => 41,
    'cliente_id' => 41,
    'contenido' => 'Estado inicial: NO',
    'created_at' => '2026-04-17 18:15:07',
    'updated_at' => '2026-04-17 18:15:07',
  ),
  40 => 
  array (
    'id' => 42,
    'cliente_id' => 42,
    'contenido' => 'Estado inicial: NO',
    'created_at' => '2026-04-17 18:15:07',
    'updated_at' => '2026-04-17 18:15:07',
  ),
));

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
