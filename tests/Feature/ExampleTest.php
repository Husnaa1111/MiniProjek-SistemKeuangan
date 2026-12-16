<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_landing_page_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('SakuKampus')
            ->assertSee('Atur Uang Saku Kuliah');
    }
}
