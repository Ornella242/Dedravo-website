<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PiecesIdentiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        {
            DB::table('pieces_identite')->insert([
                [
                    'nom_piece' => 'CIP',
                ],
                [
                    'nom_piece' => 'Carte d\'identité',
                ],
                [
                    'nom_piece' => 'Passeport',
                ],
                [
                    'nom_piece' => 'Permis de conduire',
                ],
            ]);
        }
    }
}
