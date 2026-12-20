<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Publisher;

class PublisherSeeder extends Seeder
{
    public function run(): void
    {
        $publishers = [
            'Gramedia',
            'Erlangga',
            'Andi Publisher',
            'Mizan',
            'Informatika',
        ];

        foreach ($publishers as $publisher) {
            Publisher::firstOrCreate([
                'nama_penerbit' => $publisher,
            ]);
        }
    }
}
