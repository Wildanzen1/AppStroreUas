<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_redirects_root_to_catalog_and_renders_successfully(): void
    {
        $this->get('/')
            ->assertRedirect(route('applications.index'));

        $this->get(route('applications.index'))
            ->assertOk();
    }
}
