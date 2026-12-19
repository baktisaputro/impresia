<?php

namespace App\Http\Controllers;

use App\Enums\MessageStatus;
use App\Mail\NewContactMessage;
use App\Models\Message;
use App\Models\Page;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ContactController extends Controller
{
    public const BUDGETS = ['< Rp10 juta', 'Rp10–25 juta', 'Rp25–50 juta', 'Rp50–100 juta', '> Rp100 juta', 'Belum tahu'];

    public function show(): View
    {
        $page = Page::bySlug('contact');

        return view('pages.contact', [
            'page' => $page,
            'sections' => $page?->visibleSections() ?? collect(),
            'services' => Service::query()->visible()->ordered()->pluck('name'),
            'budgets' => self::BUDGETS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        // Honeypot: kolom tersembunyi yang hanya diisi bot. Pura-pura berhasil agar bot tidak mencoba lagi.
        if (filled($request->input('website'))) {
            return redirect()->route('contact')->with('sent', true);
        }

        $allowedServices = Service::query()->visible()->ordered()->pluck('name')->all();
        $allowedServices[] = 'Lainnya';

        $noLinks = function (string $attribute, mixed $value, \Closure $fail): void {
            $text = (string) $value;
            if (preg_match('~https?://|www\.|\[/?url\b|<a\b~i', $text)) {
                $fail(__('Kolom :attribute tidak boleh berisi tautan.'));
            }
        };

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'regex:/^[\pL\pN\s.,\'()&\-]+$/u', $noLinks],
            'company' => ['nullable', 'string', 'max:160', $noLinks],
            'email' => ['required', 'email:rfc', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\\s.-]{6,40}$/'],
            'service' => ['nullable', 'string', 'max:120', Rule::in($allowedServices)],
            'budget' => ['nullable', 'string', Rule::in(self::BUDGETS)],
            'body' => ['required', 'string', 'min:10', 'max:5000', $noLinks, function (string $attribute, mixed $value, \Closure $fail): void {
                $text = (string) $value;
                // Tolak pesan promosi/spam yang menyisipkan domain/tautan.
                if (preg_match_all('~https?://|www\.|\b[\w-]+\.(com|net|org|id|io|co|xyz|site|info|biz|top|ru|cn|me|app|dev)\b~i', $text) > 0) {
                    $fail('Pesan tidak boleh berisi tautan/promosi.');
                }
            }],
        ]);

        $this->verifyTurnstile($request);

        $message = Message::query()->create([
            ...$data,
            'status' => MessageStatus::New,
            'ip' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 300),
        ]);

        if ($to = config('impresia.contact_notify_email') ?: setting('contact.email')) {
            Mail::to($to)->queue(new NewContactMessage($message));
        }

        return redirect()->route('contact')->with('sent', true);
    }

    /** Cloudflare Turnstile opsional: hanya diperiksa bila kunci diisi di .env. */
    private function verifyTurnstile(Request $request): void
    {
        $secret = config('impresia.turnstile.secret_key');
        $siteKey = config('impresia.turnstile.site_key');
        $hostnames = (array) config('impresia.turnstile.hostnames', []);
        $action = 'contact';

        if (! $secret || ! $siteKey || $hostnames === []) {
            return;
        }

        $token = (string) $request->input('cf-turnstile-response');
        $invalid = fn () => throw ValidationException::withMessages(['body' => __('Verifikasi anti-spam gagal. Muat ulang halaman lalu coba lagi.')]);

        if ($token === '' || strlen($token) > 2048) {
            $invalid();
        }

        try {
            $result = Http::asForm()->timeout(10)->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => $secret,
                'response' => $token,
                'remoteip' => $request->ip(),
            ])->json();
        } catch (\Throwable) {
            $result = null;
        }

        $ok = is_array($result)
            && ($result['success'] ?? false) === true
            && ($result['action'] ?? null) === $action
            && in_array($result['hostname'] ?? null, $hostnames, true);

        if (! $ok) {
            $invalid();
        }
    }
}
