<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Equipment;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        Equipment::insert([
            [
                'model' => 'Imprimante HP LaserJet Pro',
                'serial_number' => 'SN-HP-98765',
                'room' => 'Salle B2 - Étage 1',
                'last_maintenance' => '2025-12-01',
                'qr_code' => 'EQ-PRINTER-001',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'model' => 'Projecteur Epson PowerLite',
                'serial_number' => 'SN-EP-54321',
                'room' => 'Amphi 3 - Bâtiment C',
                'last_maintenance' => '2026-01-15',
                'qr_code' => 'EQ-PROJECTOR-002',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'model' => 'Écran interactif SMART Board',
                'serial_number' => 'SN-SM-11223',
                'room' => 'Salle Info A1',
                'last_maintenance' => '2026-02-10',
                'qr_code' => 'EQ-SCREEN-003',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}