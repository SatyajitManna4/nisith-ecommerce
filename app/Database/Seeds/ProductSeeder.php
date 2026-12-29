<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        //
        $data = [
            [
                'products_name'=>'NoteBook',
                'products_description'=>'double ruled notebook',
                'products_price'=>'45',
                'products_imageaddress'=>'https://paperit.in/cdn/shop/files/pomelli_photoshoot_image_1_1_0429-22_1024x.jpg?v=1777460198'
            ],
            [
                'products_name'=>'Pen',
                'products_description'=>'blue ball pen',
                'products_price'=>'3',
                'products_imageaddress'=>'https://en.wikipedia.org/wiki/Ballpoint_pen',
            ],
            [
                'products_name'=>'Laptop',
                'products_description'=>'acer i7',
                'products_price'=>'45000',
                'products_imageaddress'=>    'https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcQEKoPIvoTHvj2oEYurpZgA7qBq0jIyzQo92eR7JlsR7-0DnqRwhT-PvzNRYgzeavKQJvKX8I3IhMnblzlPQyJX59pojpGrV4NGw49zV87s1qSjim3GzTFdxAOih5pCl4BFAuhwhUrnOw&usqp=CAc',
            ],
            [
                'products_name'=>'Charger',
                'products_description'=>'mobile charger type C',
                'products_price'=>'900',
                'products_imageaddress'=>'https://www.portronics.com/products/adapto-65b?srsltid=AY6E960hzw23XyQK1PCwUbT_agqTDsr4Wjk4CMYp7ob6Ty7zOGZReDU6',
            ],
            [
                'products_name'=>'Monitor',
                'products_description'=>'desktop monitor',
                'products_price'=>'4500',
                'products_imageaddress'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTFrYjjjCvoPE8qA-JJQcjCU5yZAaxp_h5tG3pWSEzzUg&s=10',
            ],
            [
                'products_name'=>'Mouse',
                'products_description'=>'wireless mouse',
                'products_price'=>'1700',
                'products_imageaddress'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRACyXw5N7dX3aM-YGIcMjVULufbfQMLTstN-4Y9hjGDw&s=10',
            ],
            [
                'products_name'=>'Earbuds',
                'products_description'=>'boat earbuds 310 pro',
                'products_price'=>'730',
                'products_imageaddress'=>'https://www.google.com/imgres?q=boat%20earbuds%20310%20pro&imgurl=http%3A%2F%2Fwww.boat-lifestyle.com%2Fcdn%2Fshop%2Ffiles%2FArtboard1_3b27e703-000f-4f72-aa1f-b81f561b49e9.png%3Fv%3D1716613746&imgrefurl=https%3A%2F%2Fwww.boat-lifestyle.com%2Fproducts%2Fairdopes-311-pro-wireless-earbuds%3Fsrsltid%3DAY6E963Tkv_qfqTs4QjAlkxQjcDL_RWOHr99mF9NcaFQM6G8ih-5xmPn&docid=LcRG0pnUpRNW0M&tbnid=ZwJgZRzIFtwMcM&vet=12ahUKEwj12KCm9veYAxVE4DgGHbsHChoQnPAOegQILhAA..i&w=1300&h=1300&hcb=2&ved=2ahUKEwj12KCm9veYAxVE4DgGHbsHChoQnPAOegQILhAA',
            ],
            [
                'products_name'=>'Kurkure',
                'products_description'=>'spicy potato chips',
                'products_price'=>'30',
                'products_imageaddress'=>'https://www.amazon.in/Kurkure-Masala-Munch-50g/dp/B00TDGD374',
            ],
            [
                'products_name'=>'Kitkat',
                'products_description'=>'kitkat chocolate',
                'products_price'=>'30',
                'products_imageaddress'=>'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTBWCWgll4rU1Y_HW8NNhM3rQR0km2uk7wUsTqMs0rXZjMK0J_heXFc6pdQZbw8ndofiz-yXjwDnDGYnM-fTslwYejq5Rnz22wM7PjlY-XQ&s=10',
            ],
            [
                'products_name'=>'Pigeon',
                'products_description'=>'electric kettle ',
                'products_price'=>'899',
                'products_imageaddress'=>'https://encrypted-tbn3.gstatic.com/shopping?q=tbn:ANd9GcSMLlXElqt7Y_p9217r0B0MqLWNFWYW823M6IdWVmoJowEFo2HEYNC2V8xlhCebnvsrIl_2WEtHYjxpwWbIsVW7hSlLpqZyCw',

            ],

        ];
        $this->db->table('products')->insertBatch($data);
    }
}
