<?php

namespace Database\Seeders;

use App\Models\Food;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $food_list = [
            [
                'name' => 'Rollitos de primavera',
                'slot' => 'rollitos_primavera',
                'chinese_name' => '春卷, chūn juǎn',
                'food_type' => 'Entrada',
                'price' => '7000'
            ],
            [
                'name' => 'Wantán frito o al vapor',
                'slot' => 'wantan_frito',
                'chinese_name' => '馄饨, húntun',
                'food_type' => 'Entrada',
                'price' => '7000'
            ],
            [
                'name' => 'Sopa agripicante',
                'slot' => 'sopa_agripicante',
                'chinese_name' => '酸辣汤, suān là tāng',
                'food_type' => 'Entrada',
                'price' => '7000'
            ],
            [
                'name' => 'Sopa de wantán',
                'slot' => 'sopa_wantan',
                'food_type' => 'Entrada',
                'price' => '7000'
            ],
            [
                'name' => 'Pollo agridulce',
                'slot' => 'pollo_agridulce',
                'chinese_name' => '糖醋鸡, táng cù jī',
                'food_type' => 'Plato principal',
                'price' => '7000'
            ],
            [
                'name' => 'Arroz frito',
                'slot' => 'arroz_frito',
                'chinese_name' => '炒饭, chǎofàn',
                'food_type' => 'Plato principal',
                'price' => '7000'
            ],
            [
                'name' => 'Chow mein (fideos fritos)',
                'slot' => 'chow_mein',
                'chinese_name' => '炒面, chǎo miàn',
                'food_type' => 'Plato principal',
                'price' => '7000'
            ],
            [
                'name' => 'Pato pekinés',
                'slot' => 'pato_pekines',
                'chinese_name' => '北京烤鸭, běijīng kǎoyā',
                'food_type' => 'Plato principal',
                'price' => '7000'
            ],
            [
                'name' => 'Cerdo agridulce',
                'slot' => 'cerdo_agridulce',
                'chinese_name' => '糖醋猪肉, táng cù zhūròu',
                'food_type' => 'Plato principal',
                'price' => '7000'
            ],
            [
                'name' => 'Ternera con brócoli',
                'slot' => 'ternera_brocoli',
                'chinese_name' => '西兰花牛肉, xīlánhuā niúròu',
                'food_type' => 'Plato principal',
                'price' => '7000'
            ],
            [
                'name' => 'Pan chino frito',
                'slot' => 'pan_chino_frito',
                'food_type' => 'Acompañamiento',
                'price' => '7000'
            ],
            [
                'name' => 'Ensalada de algas',
                'slot' => 'ensalada_algas',
                'food_type' => 'Acompañamiento',
                'price' => '7000'
            ],
            [
                'name' => 'Vegetales salteados',
                'slot' => 'vegetales_salteados',
                'food_type' => 'Acompañamiento',
                'price' => '7000'
            ],
            [
                'name' => 'Pastelitos de luna',
                'slot' => 'pastelitos_luna',
                'chinese_name' => '月饼, yuèbǐng',
                'food_type' => 'Postre',
                'price' => '7000'
            ],
            [
                'name' => 'Helado frito',
                'slot' => 'helado_frito',
                'food_type' => 'Postre',
                'price' => '7000'
            ],
            [
                'name' => 'Buñuelos de plátano',
                'slot' => 'bunuelos_platano',
                'food_type' => 'Postre',
                'price' => '7000'
            ],
            [
                'name' => 'Té verde',
                'slot' => 'te_verde',
                'food_type' => 'Bebida',
                'price' => '7000'
            ],
            [
                'name' => 'Té de jazmín',
                'slot' => 'te_jazmin',
                'food_type' => 'Bebida',
                'price' => '7000'
            ],
            [
                'name' => 'Sake o licor de arroz',
                'slot' => 'sake',
                'food_type' => 'Bebida',
                'price' => '7000'
            ],
            [
                'name' => 'Lichi o bebidas de frutas exóticas',
                'slot' => 'lichi',
                'food_type' => 'Bebida',
                'price' => '7000'
            ]
        ];
        
        foreach ($food_list as $food){
            Food::create($food);
        }
    }
}
