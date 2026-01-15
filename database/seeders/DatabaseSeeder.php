<?php

namespace Database\Seeders;

use App\Models\Property;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
       
        $mapaEspaña = [
            'A Coruña' => ['Calle Real', 'Avenida de la Marina', 'Plaza de María Pita'],
            'Alava' => ['Calle Dato', 'Plaza de la Virgen Blanca', 'Paseo de la Senda'],
            'Albacete' => ['Calle Ancha', 'Avenida de España', 'Paseo de la Libertad'],
            'Alicante' => ['Explanada de España', 'Avenida Maisonnave', 'Calle Gerona'],
            'Almería' => ['Paseo de Almería', 'Avenida Federico García Lorca', 'Calle de las Tiendas'],
            'Asturias' => ['Calle Uría', 'Calle Corrida', 'Paseo de los Álamos'],
            'Avila' => ['Calle de San Segundo', 'Plaza de Santa Teresa', 'Paseo del Rastro'],
            'Badajoz' => ['Calle Juan Carlos I', 'Paseo de San Francisco', 'Menacho'],
            'Barcelona' => ['Passeig de Gràcia', 'Las Ramblas', 'Avinguda Diagonal', 'Carrer de Mallorca'],
            'Burgos' => ['Paseo del Espolón', 'Calle de la Paloma', 'Avenida del Arlanzón'],
            'Cáceres' => ['Calle Pintores', 'Plaza Mayor', 'Avenida de España'],
            'Cádiz' => ['Calle Ancha', 'Avenida Campo del Sur', 'Paseo Marítimo'],
            'Cantabria' => ['Paseo de Pereda', 'Calle Castelar', 'Avenida Reina Victoria'],
            'Castellón' => ['Calle Colón', 'Plaza de la Independencia', 'Avenida del Rey'],
            'Ceuta' => ['Calle Real', 'Paseo del Revellín', 'Gran Vía'],
            'Ciudad Real' => ['Calle Alarcos', 'Plaza Mayor', 'Calle Paloma'],
            'Córdoba' => ['Calle Judería', 'Avenida del Gran Capitán', 'Paseo de la Victoria'],
            'Cuenca' => ['Calle Carretería', 'Plaza Mayor', 'Calle de San Pedro'],
            'Formentera' => ['Paseo de la Marina', 'Es Pujols', 'Sant Francesc Xavier'],
            'Girona' => ['Rambla de la Llibertat', 'Carrer de la Força', 'Plaça del Vi'],
            'Granada' => ['Calle Recogidas', 'Gran Vía de Colón', 'Paseo de los Tristes'],
            'Guadalajara' => ['Calle Mayor', 'Paseo del Coso', 'Avenida del Ejército'],
            'Guipuzcoa' => ['Paseo de la Concha', 'Calle Hernani', 'Avenida de la Libertad'],
            'Huelva' => ['Calle Concepción', 'Gran Vía', 'Paseo de la Ría'],
            'Huesca' => ['Coso Alto', 'Plaza de Navarra', 'Calle de San Lorenzo'],
            'Ibiza' => ['Vara de Rey', 'Marina Botafoch', 'Carrer d’Enmig'],
            'Jaén' => ['Calle Navas de Tolosa', 'Paseo de la Estación', 'Plaza de la Constitución'],
            'La Rioja' => ['Calle Laurel', 'Avenida de la Solidaridad', 'San Juan'],
            'Las Palmas de Gran Canaria' => ['Calle Mayor de Triana', 'Avenida de las Canteras', 'León y Castillo'],
            'Gran Canaria' => ['Maspalomas', 'Meloneras', 'Paseo de Chil'],
            'Fuerteventura' => ['Corralejo', 'Morro Jable', 'Puerto del Rosario'],
            'Lanzarote' => ['Puerto del Carmen', 'Playa Blanca', 'Arrecife'],
            'León' => ['Calle Ancha', 'Ordoño II', 'Barrio Húmedo'],
            'Lérida' => ['Carrer Major', 'Avinguda de Blondel', 'Plaça de Sant Joan'],
            'Lugo' => ['Rúa de San Pedro', 'Ronda de la Muralla', 'Praza Maior'],
            'Madrid' => ['Gran Vía', 'Paseo de la Castellana', 'Serrano', 'Puerta del Sol'],
            'Málaga' => ['Calle Larios', 'Paseo Marítimo Pablo Picasso', 'Alameda Principal'],
            'Mallorca' => ['Paseo del Borne', 'Paseo Marítimo', 'Jaime III'],
            'Menorca' => ['Puerto de Mahón', 'Ciutadella', 'Paseo de San Nicolás'],
            'Murcia' => ['Gran Vía Escultor Salzillo', 'Platería', 'Trapería'],
            'Navarra' => ['Calle Estafeta', 'Avenida Carlos III', 'Paseo de Sarasate'],
            'Orense' => ['Rúa del Paseo', 'Rúa de Santo Domingo', 'Plaza Mayor'],
            'Palencia' => ['Calle Mayor', 'Paseo del Salón', 'Plaza de la Inmaculada'],
            'Pontevedra' => ['Calle de la Peregrina', 'Calle del Príncipe', 'García Barbón'],
            'Salamanca' => ['Rúa Mayor', 'Plaza Mayor', 'Calle de la Compañía'],
            'Santa Cruz de Tenerife' => ['Calle Castillo', 'Avenida de Anaga', 'Rambla de Santa Cruz'],
            'Tenerife' => ['Avenida de la Constitución', 'Paseo de San Telmo', 'Costa Adeje'],
            'La Gomera' => ['Calle Real (San Sebastián)', 'Valle Gran Rey'],
            'La Palma' => ['Calle O’Daly', 'Avenida Marítima'],
            'El Hierro' => ['Calle Doctor Quintero', 'Puerto de la Estaca'],
            'Segovia' => ['Calle Real', 'Avenida Fernández Ladreda', 'Plaza del Azoguejo'],
            'Sevilla' => ['Calle Sierpes', 'Calle Betis', 'Avenida de la Constitución'],
            'Soria' => ['Calle El Collado', 'Plaza Mayor', 'Mariano Granados'],
            'Tarragona' => ['Rambla Nova', 'Part Alta', 'Passeig de Sant Antoni'],
            'Teruel' => ['Plaza del Torico', 'Paseo del Óvalo', 'Calle de San Juan'],
            'Toledo' => ['Calle Comercio', 'Cuesta de las Armas', 'Paseo del Tránsito'],
            'Valencia' => ['Calle Colón', 'Calle de la Paz', 'Avenida del Puerto'],
            'Valladolid' => ['Calle Santiago', 'Paseo de Zorrilla', 'Acera de Recoletos'],
            'Vizcaya' => ['Gran Vía de Bilbao', 'Indautxu', 'Mazarredo'],
            'Zamora' => ['Calle Santa Clara', 'Rúa de los Francos', 'Plaza Mayor'],
            'Zaragoza' => ['Paseo de la Independencia', 'Calle Alfonso I', 'El Coso'],
        ];

      
        $tiposPrincipales = [
            'Piso / Apartamento' => 'Vivienda con habitaciones separadas (dormitorios, salón, cocina, baño) y balcón o terraza.',
            'Ático' => 'Último piso del edificio con terraza privada y vistas exclusivas, acabado de lujo.',
            'Estudio' => 'Espacio optimizado que integra salón, cocina y dormitorio en una sola estancia funcional.',
            'Loft' => 'Espacio diáfano y amplio de diseño industrial con techos altos y sin divisiones internas.',
            'Dúplex / Tríplex' => 'Vivienda de varias plantas conectadas por escalera interior, ofreciendo total separación de ambientes.',
            'Bajo con jardín' => 'Planta baja con jardín privado, ideal para familias o mascotas en zonas residenciales.',
            'Apartamento en Urbanización' => 'Ubicado en complejo residencial con servicios de piscina, gimnasio y zonas verdes.'
        ];

        $ciudadesNombres = array_keys($mapaEspaña);
        $tiposNombres = array_keys($tiposPrincipales);

        for ($i = 0; $i < 300; $i++) {
            $ciudad = $ciudadesNombres[array_rand($ciudadesNombres)];
            $calle = $mapaEspaña[$ciudad][array_rand($mapaEspaña[$ciudad])];
            $tipo = $tiposNombres[array_rand($tiposNombres)];
            $definicion = $tiposPrincipales[$tipo];

            Property::create([
                'title' => "$tipo en $calle",
                'city' => $ciudad,
                'address' => "$calle, " . rand(1, 199),
                'price_per_night' => rand(50, 480),
                'capacity' => rand(1, 8),
                'description' => "$definicion Ubicado en el corazón de $ciudad, este alojamiento en la emblemática $calle ofrece todas las comodidades modernas.",
            ]);
        }
    }
}