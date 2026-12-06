<?php

namespace Tests\Feature;

use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantLoginTest extends TestCase
{
    /**
     * @test
     */
    public function test_tenant_can_login()
    {
        // Skip for now as we don't want to refresh the user's DB in WAMP if not using a separate test DB
        $this->markTestSkipped('Skipping database-dependent test to avoid affecting local WAMP data. Manual verification is recommended.');

        /*
        $tenant = Tenant::factory()->create([
            'email' => 'tenant@example.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->post('/tenant/login', [
            'email' => $tenant->email,
            'password' => 'password',
            'math_captcha' => $this->app['session']->get('math_captcha_num1') + $this->app['session']->get('math_captcha_num2'),
        ]);

        $response->assertRedirect('/tenant');
        $this->assertAuthenticatedAs($tenant, 'tenant');
        */
    }
}
