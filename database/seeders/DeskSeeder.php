<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\GurdwaraCard::query()->updateOrCreate(
            ['gurdwara_name' => 'Gurdwara 1'],
            [
                'gurdwara_name' => 'Gurdwara 1',
                'city_name' => 'City 1',
                'diwan_time' => 'Diwan 1',
                'langar_daily' => true,
                'checked_on' => '2026-12-02',
                'visited' => true,
                'note' => 'Notes for note on record 1.'
            ]
        );
        \App\Models\GurdwaraCard::query()->updateOrCreate(
            ['gurdwara_name' => 'Gurdwara 2'],
            [
                'gurdwara_name' => 'Gurdwara 2',
                'city_name' => 'City 2',
                'diwan_time' => 'Diwan 2',
                'langar_daily' => false,
                'checked_on' => '2026-12-03',
                'visited' => false,
                'note' => 'Notes for note on record 2.'
            ]
        );
        \App\Models\GurdwaraCard::query()->updateOrCreate(
            ['gurdwara_name' => 'Gurdwara 3'],
            [
                'gurdwara_name' => 'Gurdwara 3',
                'city_name' => 'City 3',
                'diwan_time' => 'Diwan 3',
                'langar_daily' => true,
                'checked_on' => '2026-12-04',
                'visited' => true,
                'note' => 'Notes for note on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Gurudwaranear Gurdwara',
                'reach' => 'desk1@gurdwara-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'granthi',
                'place_name' => 'Gurudwaranear Gurdwara',
                'reach' => 'desk2@gurdwara-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'sevadar',
                'place_name' => 'Gurudwaranear Gurdwara',
                'reach' => 'desk3@gurdwara-finder.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
    }
}
