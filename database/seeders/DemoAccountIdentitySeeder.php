<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoAccountIdentitySeeder extends Seeder
{
    /**
     * Memperbarui email akun demo yang sudah ada tanpa membuat atau menghapus akun.
     */
    public function run(): void
    {
        $emailChanges = [
            'admin@finora.test' => 'admin@ethesgate.test',
            'andi@finora.test' => 'andi@ethesgate.test',
            'budi@finora.test' => 'budi@ethesgate.test',
            'citra@finora.test' => 'citra@ethesgate.test',
            'dina@finora.test' => 'dina@ethesgate.test',
        ];

        DB::transaction(function () use ($emailChanges): void {
            foreach ($emailChanges as $oldEmail => $newEmail) {
                $oldAccount = DB::table('users')
                    ->where('email', $oldEmail)
                    ->lockForUpdate()
                    ->first();
                $newAccount = DB::table('users')
                    ->where('email', $newEmail)
                    ->lockForUpdate()
                    ->first();

                if ($oldAccount && $newAccount && $oldAccount->id !== $newAccount->id) {
                    throw new \RuntimeException(
                        "Email tujuan {$newEmail} sudah digunakan akun lain; tidak ada akun yang diubah."
                    );
                }

                if ($oldAccount) {
                    $changes = ['email' => $newEmail];

                    if ($oldEmail === 'admin@finora.test') {
                        $changes['name'] = 'Administrator ETHES GATE';
                    }

                    DB::table('users')
                        ->where('id', $oldAccount->id)
                        ->update($changes);
                } elseif ($newAccount && $newEmail === 'admin@ethesgate.test') {
                    DB::table('users')
                        ->where('id', $newAccount->id)
                        ->update(['name' => 'Administrator ETHES GATE']);
                }
            }
        });
    }
}
