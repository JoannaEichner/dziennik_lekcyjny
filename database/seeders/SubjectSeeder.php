<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            'Matematyka',
            'Język polski',
            'Informatyka',
            'Język angielski',
            'Język niemiecki',
            'Historia',
            'Geografia',
            'Biologia',
            'Chemia',
            'Fizyka',
            'Wychowanie fizyczne',
            'Plastyka',
            'Muzyka',
            'Edukacja dla bezpieczeństwa',
        ];

        foreach ($subjects as $name) {
            Subject::firstOrCreate([
                'name' => $name,
            ]);
        }
    }
}
