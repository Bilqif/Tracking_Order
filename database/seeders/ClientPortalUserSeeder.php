<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientPortalUserSeeder extends Seeder
{
    public function run(): void
    {
        Client::query()->updateOrCreate(
            ['email' => 'client@gmail.com'],
            [
                'nama_client' => 'Client',
                'alamat' => 'Alamat client (ubah di menu admin jika perlu)',
                'password' => '56789',
            ]
        );
    }
}
