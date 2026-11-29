<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Tests\TestCase;

class LayoutTest extends TestCase
{
    public function test_home_page_uses_adminlte4_layout_and_existing_assets(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('theme/adminlte/dist/css/adminlte.min.css', false);
        $response->assertSee('theme/adminlte/dist/js/adminlte.min.js', false);
        $response->assertSee('app-wrapper', false);

        $this->assertTrue(File::exists(public_path('theme/adminlte/dist/css/adminlte.min.css')));
        $this->assertTrue(File::exists(public_path('theme/adminlte/dist/js/adminlte.min.js')));
    }
}
