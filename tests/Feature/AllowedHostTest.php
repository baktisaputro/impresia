<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AllowedHostTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        config(['impresia.page_cache' => false]);
    }

    public function test_unknown_host_redirects_to_canonical(): void
    {
        config(['impresia.allowed_hosts' => ['cvimpresia.com', 'www.cvimpresia.com']]);

        $this->get('http://www.cvimpresia.pesantrenriyadhulquran.com/')
            ->assertRedirect('https://cvimpresia.com/');
    }

    public function test_canonical_host_is_served(): void
    {
        $this->get('http://cvimpresia.com/')->assertOk();
    }
}
