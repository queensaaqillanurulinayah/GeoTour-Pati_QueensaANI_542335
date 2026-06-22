<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Feature;
use App\Models\Review;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat user admin
        $admin = User::create([
            'name'     => 'Queensa Aqilla Nurul Inayah',
            'email'    => 'aqillaqueensa9@gmail.com',
            'password' => Hash::make('queensaaqilla8_'),
            'role'     => 'admin',
        ]);

        // Seed: titik wisata
        $pantai = Feature::create([
            'user_id'     => $admin->id,
            'name'        => 'Pantai Karobelah',
            'description' => 'Pantai indah di pesisir utara Pati dengan pemandangan sunrise yang memukau dan ombak yang tenang.',
            'type'        => 'point',
            'latitude'    => -6.7231,
            'longitude'   => 111.0372,
        ]);

        $makam = Feature::create([
            'user_id'     => $admin->id,
            'name'        => 'Makam Syekh Jangkung',
            'description' => 'Situs wisata religi bersejarah di Pati yang sering dikunjungi peziarah dari berbagai daerah.',
            'type'        => 'point',
            'latitude'    => -6.7544,
            'longitude'   => 111.0285,
        ]);

        // Seed: garis jalur wisata
        $jalur = Feature::create([
            'user_id'     => $user->id,
            'name'        => 'Jalur Wisata Muria',
            'description' => 'Jalur trekking menuju Gunung Muria yang melewati hutan pinus dengan pemandangan indah.',
            'type'        => 'line',
            'coordinates' => json_encode([
                [-6.70, 111.00],
                [-6.71, 111.01],
                [-6.72, 111.02],
                [-6.73, 111.03],
            ]),
        ]);

        // Seed: poligon kawasan
        $kawasan = Feature::create([
            'user_id'     => $admin->id,
            'name'        => 'Kawasan Hutan Lindung Pati',
            'description' => 'Kawasan hutan lindung yang menjadi paru-paru Kabupaten Pati dan habitat satwa liar.',
            'type'        => 'polygon',
            'coordinates' => json_encode([
                [-6.72, 111.01],
                [-6.71, 111.02],
                [-6.72, 111.03],
                [-6.73, 111.02],
                [-6.72, 111.01],
            ]),
        ]);

        // Seed: review
        Review::create([
            'feature_id' => $pantai->id,
            'user_id'    => $user->id,
            'rating'     => 5,
            'comment'    => 'Pantai yang sangat indah! Sunrise-nya luar biasa memukau.',
        ]);

        Review::create([
            'feature_id' => $makam->id,
            'user_id'    => $user->id,
            'rating'     => 4,
            'comment'    => 'Tempat yang sakral dan nyaman untuk berziarah.',
        ]);

        Review::create([
            'feature_id' => $jalur->id,
            'user_id'    => $admin->id,
            'rating'     => 4,
            'comment'    => 'Jalurnya menantang tapi pemandangannya luar biasa!',
        ]);
    }
}
