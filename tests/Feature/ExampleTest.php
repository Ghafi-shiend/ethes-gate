<?php

namespace Tests\Feature;

// Menguji respons awal aplikasi ETHES GATE.

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_public_landing_page_links_to_login_and_registration(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('ETHES GATE')
            ->assertSee('CASH MANAGEMENT SYSTEM')
            ->assertSee('Manajemen Kas')
            ->assertSee('Approval')
            ->assertSee('Transfer')
            ->assertSee('Laporan')
            ->assertSee(route('login'), false)
            ->assertSee(route('register'), false);

        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }
}
