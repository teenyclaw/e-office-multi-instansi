<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_operator_tidak_bisa_akses_manajemen_pengguna(): void
    {
        $this->seedPermissions();
        $instansi = $this->makeInstansi('eee');
        $operator = $this->makeUser($instansi, 'Operator');

        $response = $this->actingAs($operator)->get(route('users.index'));
        $response->assertForbidden();
    }

    public function test_admin_instansi_bisa_akses_manajemen_pengguna(): void
    {
        $this->seedPermissions();
        $instansi = $this->makeInstansi('fff');
        $admin = $this->makeUser($instansi, 'Admin Instansi');

        $response = $this->actingAs($admin)->get(route('users.index'));
        $response->assertOk();
    }

    public function test_super_admin_bisa_akses_instansi(): void
    {
        $this->seedPermissions();
        $super = $this->makeSuperAdmin();

        $response = $this->actingAs($super)->get(route('instansi.index'));
        $response->assertOk();
    }

    public function test_dashboard_butuh_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }
}
