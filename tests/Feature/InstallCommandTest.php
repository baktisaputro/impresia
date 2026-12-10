<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\User;
use App\Support\ContentCache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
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

    public function test_scheduled_queue_runs_in_process_and_sends_queued_contact_mail(): void
    {
        $this->seed();
        config(['queue.default' => 'database', 'mail.default' => 'array', 'impresia.page_cache' => false]);

        $this->post('/contact', ['name' => 'Uji', 'email' => 'uji@example.com', 'body' => 'Pesan uji antrean terjadwal.'])->assertRedirect();
        $this->assertSame(1, DB::table('jobs')->count());

        $this->artisan('schedule:run')->assertSuccessful();

        $this->assertSame(0, DB::table('jobs')->count());
        $this->assertSame(0, DB::table('failed_jobs')->count());
        $this->assertCount(1, Mail::mailer()->getSymfonyTransport()->messages());
    }

    public function test_mail_test_command_reports_success(): void
    {
        config(['mail.default' => 'array']);
        $this->artisan('impresia:mail-test', ['to' => 'noreply@cvimpresia.com'])->assertSuccessful();
    }

    public function test_install_empties_public_page_cache(): void
    {
        // Seperti deploy ulang di produksi: konten sudah ada, jadi seeder tidak membuat apa pun (tanpa observer yang mengosongkan cache).
        $this->artisan('impresia:install', ['--no-cache' => true])->assertSuccessful();
        ContentCache::store()->put('page:uji', '<html>rilis lama</html>', now()->addDay());

        $this->artisan('impresia:install', ['--no-cache' => true])->assertSuccessful();

        $this->assertNull(ContentCache::store()->get('page:uji'));
    }
}
