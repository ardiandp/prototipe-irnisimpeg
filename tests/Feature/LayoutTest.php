<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class LayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_uses_adminlte4_layout_and_existing_assets(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('theme/adminlte/dist/css/adminlte.min.css', false);
        $response->assertSee('theme/adminlte/dist/js/adminlte.min.js', false);
        $response->assertSee('app-wrapper', false);
        $response->assertSee('app-header', false);
        $response->assertSee('app-sidebar', false);
        $response->assertSee('app-footer', false);
        $response->assertSee('nav-link active', false);
        $response->assertSee('SIMPEG IRNIS', false);

        $this->assertTrue(File::exists(public_path('theme/adminlte/dist/css/adminlte.min.css')));
        $this->assertTrue(File::exists(public_path('theme/adminlte/dist/js/adminlte.min.js')));
        $this->assertTrue(File::exists(public_path('theme/adminlte/dist/assets/img/AdminLTELogo.png')));
        $this->assertTrue(File::exists(public_path('theme/adminlte/dist/assets/img/avatar5.png')));
    }

    public function test_dashboard_placeholder_renders_reusable_ui_components(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Placeholder Dashboard', false);
        $response->assertSee('small-box', false);
        $response->assertSee('table-responsive', false);
        $response->assertSee('form-select', false);
        $response->assertSee('demoConfirmModal', false);
        $response->assertSee('nav-link active', false);
    }
}
