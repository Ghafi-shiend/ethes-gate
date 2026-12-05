<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Membuat akun Admin pertama ETHES GATE.
     */
    public function run(): void
    {
        DB::transaction(function (): void {
            $legacyAdmin = DB::table('users')
                ->where('email', 'admin@finora.test')
                ->lockForUpdate()
                ->first();
            $currentAdmin = DB::table('users')
                ->where('email', 'admin@ethesgate.test')
                ->lockForUpdate()
                ->first();

            if ($legacyAdmin && $currentAdmin && $legacyAdmin->id !== $currentAdmin->id) {
                throw new \RuntimeException(
                    'Ada dua akun Admin; pembaruan email dibatalkan agar tidak menimpa akun.'
                );
            }

            $admin = $legacyAdmin ?: $currentAdmin;

            if ($admin) {
                DB::table('users')->where('id', $admin->id)->update([
                    'name' => 'Administrator ETHES GATE',
                    'email' => 'admin@ethesgate.test',
                ]);

                return;
            }

            // Buat akun awal hanya jika belum ada akun lama maupun akun baru.
            User::create([
                'name' => 'Administrator ETHES GATE',
                'email' => 'admin@ethesgate.test',
                'password' => Hash::make('AdminFinora123!'),
                'role' => 'admin',
                'division_id' => null,
            ]);
        });
    }
}