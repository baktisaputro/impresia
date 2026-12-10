<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

/** Kirim email uji langsung (tanpa antrean) untuk memastikan konfigurasi SMTP produksi. */
class MailTestCommand extends Command
{
    protected $signature = 'impresia:mail-test {to : Alamat tujuan}';

    protected $description = 'Kirim email uji untuk memeriksa pengaturan email';

    public function handle(): int
    {
        try {
            Mail::raw('Email uji dari '.config('app.url').' pada '.now()->format('j M Y H:i').'. Pengaturan email berfungsi.', function ($m) {
                $m->to($this->argument('to'))->subject('Uji email situs Impresia');
            });
        } catch (\Throwable $e) {
            $this->components->error('Gagal: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->components->info('Terkirim ke '.$this->argument('to').' lewat '.config('mail.default'));

        return self::SUCCESS;
    }
}
