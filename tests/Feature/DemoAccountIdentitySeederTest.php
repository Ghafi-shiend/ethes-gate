<?php

namespace Tests\Feature;

use App\Models\Division;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DemoAccountIdentitySeederTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Memastikan alamat akun demo berubah, data lain tetap, dan login tetap berhasil.
     */
    public function test_demo_account_emails_are_updated_without_recreating_accounts(): void
    {
        $divisionA = Division::create(['name' => 'Divisi Uji A']);
        $divisionB = Division::create(['name' => 'Divisi Uji B']);
        $accounts = [
            'admin@finora.test' => [
                'email' => 'admin@ethesgate.test',
                'name' => 'Administrator FINORA',
                'new_name' => 'Administrator ETHES GATE',
                'role' => 'admin',
                'division_id' => null,
            ],
            'andi@finora.test' => [
                'email' => 'andi@ethesgate.test',
                'name' => 'Andi Saputra',
                'role' => 'pemohon',
                'division_id' => $divisionA->id,
            ],
            'budi@finora.test' => [
                'email' => 'budi@ethesgate.test',
                'name' => 'Budi Santoso',
                'role' => 'approver',
                'division_id' => $divisionB->id,
            ],
            'citra@finora.test' => [
                'email' => 'citra@ethesgate.test',
                'name' => 'Citra Lestari',
                'role' => 'finance',
                'division_id' => $divisionA->id,
            ],
            'dina@finora.test' => [
                'email' => 'dina@ethesgate.test',
                'name' => 'Dina Putri',
                'role' => 'pemohon',
                'division_id' => $divisionB->id,
            ],
        ];
        $snapshots = [];

        foreach ($accounts as $oldEmail => $account) {
            $user = User::factory()->create([
                'name' => $account['name'],
                'email' => $oldEmail,
                'password' => Hash::make('password'),
                'role' => $account['role'],
                'division_id' => $account['division_id'],
            ]);

            $snapshots[$oldEmail] = [
                'id' => $user->id,
                'password' => $user->getRawOriginal('password'),
                'role' => $user->role,
                'division_id' => $user->division_id,
            ];
        }

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 5);

        foreach ($accounts as $oldEmail => $account) {
            $user = User::findOrFail($snapshots[$oldEmail]['id']);

            $this->assertSame($account['email'], $user->email);
            $this->assertSame($snapshots[$oldEmail]['role'], $user->role);
            $this->assertSame($snapshots[$oldEmail]['division_id'], $user->division_id);
            $this->assertSame($snapshots[$oldEmail]['password'], $user->getRawOriginal('password'));
            $this->assertSame(
                $account['new_name'] ?? $account['name'],
                $user->name
            );
            $this->assertDatabaseMissing('users', ['email' => $oldEmail]);

            $response = $this->post('/login', [
                'email' => $account['email'],
                'password' => 'password',
            ]);
            $this->assertSame(302, $response->status());
            $this->assertAuthenticatedAs($user);
            $this->post('/logout');
        }
    }

    /**
     * Memastikan seeder gagal dengan aman jika email tujuan sudah dimiliki akun lain.
     */
    public function test_demo_email_collision_does_not_change_any_account(): void
    {
        $legacy = User::factory()->create([
            'email' => 'andi@finora.test',
            'name' => 'Andi Saputra',
        ]);
        $collision = User::factory()->create([
            'email' => 'andi@ethesgate.test',
            'name' => 'Akun Email Tujuan',
        ]);

        try {
            Artisan::call('db:seed', [
                '--class' => \Database\Seeders\DemoAccountIdentitySeeder::class,
            ]);
            $this->fail('Seeder seharusnya menolak email tujuan yang sudah digunakan.');
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('Email tujuan', $exception->getMessage());
        }

        $this->assertDatabaseHas('users', [
            'id' => $legacy->id,
            'email' => 'andi@finora.test',
            'name' => 'Andi Saputra',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $collision->id,
            'email' => 'andi@ethesgate.test',
            'name' => 'Akun Email Tujuan',
        ]);
    }
}
