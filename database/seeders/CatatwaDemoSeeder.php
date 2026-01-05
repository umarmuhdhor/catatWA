<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WhatsAppAccount;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CatatwaDemoSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('DEMO_USER_EMAIL', 'demo@catatwa.local');
        $password = env('DEMO_USER_PASSWORD', 'password');
        $wa = env('DEMO_WA_IDENTIFIER', null);

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Demo User',
                'password' => Hash::make($password),
            ]
        );

        if ($wa) {
            WhatsAppAccount::firstOrCreate(
                ['wa_identifier' => $wa],
                [
                    'user_id' => $user->id,
                    'phone_number' => $wa,
                    'status' => 'CONNECTED',
                    'verified_at' => now(),
                ]
            );
        }
    }
}
