<?php

namespace Tests\Feature;

use App\Mail\NewContactMessage;
use App\Models\Message;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        config(['impresia.page_cache' => false, 'impresia.contact_rate_per_minute' => 10]);
        RateLimiter::clear('contact');
    }

    private function valid(array $extra = []): array
    {
        return ['name' => 'Budi Santoso', 'email' => 'budi@example.com', 'phone' => '0812 3456 7890',
            'service' => 'Video Profile', 'budget' => 'Belum tahu', 'body' => 'Kami butuh video profil dinas untuk Januari.', ...$extra];
    }

    public function test_valid_message_is_stored_and_notification_queued(): void
    {
        Mail::fake();

        $this->post('/contact', $this->valid())->assertRedirect('/contact')->assertSessionHas('sent');

        $this->assertDatabaseHas('messages', ['email' => 'budi@example.com', 'status' => 'new']);
        Mail::assertQueued(NewContactMessage::class);
        $this->followingRedirects()->post('/contact', $this->valid())->assertSee('Pesan terkirim');
    }

    public function test_invalid_input_shows_errors_and_keeps_old_values(): void
    {
        $this->from('/contact')->post('/contact', ['name' => '', 'email' => 'bukan-email', 'body' => 'pendek'])
            ->assertRedirect('/contact')
            ->assertSessionHasErrors(['name', 'email', 'body']);

        $this->assertDatabaseCount('messages', 0);
    }

    public function test_budget_must_be_one_of_the_options(): void
    {
        $this->post('/contact', $this->valid(['budget' => 'Rp1 miliar']))->assertSessionHasErrors('budget');
    }

    public function test_honeypot_submission_is_silently_dropped(): void
    {
        $this->post('/contact', $this->valid(['website' => 'http://spam.example']))->assertRedirect('/contact');

        $this->assertSame(0, Message::query()->count());
    }

    public function test_submissions_are_rate_limited_per_hour(): void
    {
        Mail::fake();
        config(['impresia.contact_rate_per_hour' => 2, 'impresia.contact_rate_per_minute' => 10]);

        $this->post('/contact', $this->valid())->assertRedirect();
        $this->post('/contact', $this->valid())->assertRedirect();
        $this->post('/contact', $this->valid())->assertStatus(429);
    }

    public function test_prefilled_service_from_query_string(): void
    {
        $this->get('/contact?layanan=Film')->assertOk()->assertSee('<option value="Film" selected', false);
    }
}
