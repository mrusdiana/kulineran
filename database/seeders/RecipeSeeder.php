<?php

namespace Database\Seeders;

use App\Models\Recipe;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $recipes = [
            [
                'user_id' => 1,
                'category_id' => 1,
                'name' => 'Rendang Padang',
                'origin' => 'Sumatera Barat',
                'image' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=800&q=80',
                'description' => 'Daging sapi yang dimasak perlahan bersama santan dan rempah pilihan hingga bumbu meresap sempurna dan berwarna cokelat gelap.'
            ],
            [
                'user_id' => 1,
                'category_id' => 1,
                'name' => 'Sate Ayam Madura',
                'origin' => 'Jawa Timur',
                'image' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&fit=crop&w=800&q=80',
                'description' => 'Potongan daging ayam panggang di atas arang dengan siraman bumbu kacang gurih, kecap manis, dan taburan bawang goreng.'
            ],
            [
                'user_id' => 2,
                'category_id' => 1,
                'name' => 'Soto Betawi',
                'origin' => 'DKI Jakarta',
                'image' => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?auto=format&fit=crop&w=800&q=80',
                'description' => 'Sup daging sapi berkuah santan dan susu yang gurih, disajikan dengan kentang goreng, tomat, daun bawang, dan emping.'
            ],
            [
                'user_id' => 2,
                'category_id' => 2,
                'name' => 'Cilok Bumbu Kacang',
                'origin' => 'Jawa Barat',
                'image' => 'https://images.unsplash.com/photo-1529042410759-befb1204b468?auto=format&fit=crop&w=800&q=80',
                'description' => 'Aci dicolok kenyal khas Bandung yang disajikan hangat dengan saus kacang pedas manis dan perasan jeruk limau.'
            ],
            [
                'user_id' => 1,
                'category_id' => 2,
                'name' => 'Pempek Palembang',
                'origin' => 'Sumatera Selatan',
                'image' => 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?auto=format&fit=crop&w=800&q=80',
                'description' => 'Olahan ikan dan sagu yang digoreng renyah, disajikan dengan kuah cuko asam pedas manis dan potongan timun segar.'
            ],
            [
                'user_id' => 2,
                'category_id' => 3,
                'name' => 'Es Cendol Dawet',
                'origin' => 'Jawa Tengah',
                'image' => 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?auto=format&fit=crop&w=800&q=80',
                'description' => 'Minuman segar dari tepung beras berwarna hijau pandan, dipadukan dengan santan gurih, gula merah cair, dan es batu.'
            ],
            [
                'user_id' => 1,
                'category_id' => 3,
                'name' => 'Wedang Jahe',
                'origin' => 'DI Yogyakarta',
                'image' => 'https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&w=800&q=80',
                'description' => 'Minuman tradisional hangat dari jahe bakar, serai, daun pandan, dan gula aren yang menenangkan tenggorokan.'
            ],
            [
                'user_id' => 2,
                'category_id' => 4,
                'name' => 'Sambal Matah',
                'origin' => 'Bali',
                'image' => 'https://images.unsplash.com/photo-1596040033229-a9821ebd058d?auto=format&fit=crop&w=800&q=80',
                'description' => 'Sambal mentah segar dari irisan bawang merah, cabai rawit, serai, daun jeruk, dan siraman minyak kelapa hangat.'
            ],
            [
                'user_id' => 1,
                'category_id' => 4,
                'name' => 'Sambal Terasi',
                'origin' => 'Jawa Barat',
                'image' => 'https://images.unsplash.com/photo-1589302168068-964664d93dc0?auto=format&fit=crop&w=800&q=80',
                'description' => 'Sambal klasik dengan perpaduan cabai merah, tomat, bawang, dan terasi bakar yang harum serta menggugah selera.'
            ],
            [
                'user_id' => 2,
                'category_id' => 5,
                'name' => 'Klepon Pandan',
                'origin' => 'Jawa Timur',
                'image' => 'https://images.unsplash.com/photo-1587314168485-3236d6710814?auto=format&fit=crop&w=800&q=80',
                'description' => 'Kue ketan bulat berisi gula merah cair yang lumer di mulut, dibalut parutan kelapa gurih.'
            ]
        ];

        foreach ($recipes as $recipe) {
            Recipe::create($recipe);
        }
    }
}
