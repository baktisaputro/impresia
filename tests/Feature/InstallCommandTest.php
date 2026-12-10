<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InstallCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_install_creates_admin_from_password_file_and_is_idempotent(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'pw');
        file_put_contents($file, "rahasia-uji-123\n");

        $this->artisan('impresia:install', ['--admin-email' => 'admin@cvimpresia.com', '--admin-password-file' => $file, '--no-cache' => true])
            ->assertSuccessful();

        $admin = User::query()->where('email', 'admin@cvimpresia.com')->firstOrFail();
        $this->assertTrue($admin->isSuperAdmin());
        $this->assertTrue(Hash::check('rahasia-uji-123', $admin->password));
        $this->assertFileDoesNotExist($file);
        $this->assertSame(6, Page::query()->count());

        Page::bySlug('home')->sections()->where('key', 'hero')->update(['title' => 'Diubah admin']);
        $this->artisan('impresia:install', ['--admin-email' => 'admin@cvimpresia.com', '--no-cache' => true])->assertSuccessful();

        $this->assertSame(1, User::query()->where('email', 'admin@cvimpresia.com')->count());
        $this->assertSame('Diubah admin', Page::bySlug('home')->sections()->where('key', 'hero')->value('title'));
    }

    public function test_security_headers_are_sent(): void
    {
        $this->seed();
        $this->get('/')->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }
}
