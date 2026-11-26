<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;

/**
 * Data awal diambil dari simulasi OOP FlipPlay pada Modul 3
 * (urutan sama, sehingga ID 1-7 identik dengan versi terminal).
 */
class MediaSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['title' => 'Fullmetal Alchemist: Brotherhood', 'type' => 'Anime',       'genres' => ['Action', 'Adventure', 'Fantasy'], 'score' => 9.10, 'length' => 64,   'creator' => 'Bones'],
            ['title' => 'Violet Evergarden',                'type' => 'Anime',       'genres' => ['Drama', 'Fantasy'],               'score' => 8.52, 'length' => 13,   'creator' => 'Kyoto Animation'],
            ['title' => 'Your Lie in April',                'type' => 'Anime',       'genres' => ['Drama', 'Romance'],               'score' => 8.65, 'length' => 22,   'creator' => 'A-1 Pictures'],
            ['title' => 'One Piece',                        'type' => 'Manga',       'genres' => ['Action', 'Adventure'],            'score' => 9.20, 'length' => 1100, 'creator' => 'Eiichiro Oda'],
            ['title' => 'Orange',                           'type' => 'Manga',       'genres' => ['Romance', 'Slice of Life'],       'score' => 8.10, 'length' => 22,   'creator' => 'Ichigo Takano'],
            ['title' => 'Crash Landing on You',             'type' => 'Drama',       'genres' => ['Romance', 'Drama'],               'score' => 8.70, 'length' => 16,   'creator' => 'Korea Selatan'],
            ['title' => 'Sword Art Online',                 'type' => 'Light Novel', 'genres' => ['Action', 'Fantasy'],              'score' => 7.80, 'length' => 27,   'creator' => 'Reki Kawahara'],
        ];

        foreach ($items as $item) {
            Media::create($item);
        }
    }
}
