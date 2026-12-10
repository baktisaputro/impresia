<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\SuperAdminOnly;
use App\Filament\Forms\MediaPicker;
use App\Support\SettingsRepository;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Arr;
use UnitEnum;

/**
 * Pengaturan situs (tabel settings). Nama field memakai kunci bertitik (mis. contact.email) sehingga
 * state form berbentuk bertingkat; disimpan kembali sebagai kunci datar.
 */
class SiteSettings extends Page
{
    use SuperAdminOnly;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Sistem';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Pengaturan Situs';

    protected static ?string $title = 'Pengaturan Situs';

    protected static ?string $slug = 'settings';

    /** @var array<string, mixed> */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(Arr::undot(app(SettingsRepository::class)->all()));
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->components([
            Section::make('Identitas')->columns(2)->schema([
                TextInput::make('site.name')->label('Nama situs')->required()->maxLength(60),
                TextInput::make('site.legal_name')->label('Nama badan usaha')->required()->maxLength(120),
                TextInput::make('site.tagline')->label('Tagline')->maxLength(160)->columnSpanFull(),
                MediaPicker::make('site.logo', 'image', allowSvg: true)->label('Logo (latar terang)')
                    ->helperText('Kosong = logo sementara. SVG atau PNG transparan.'),
                MediaPicker::make('site.logo_dark', 'image', allowSvg: true)->label('Logo (latar biru)')
                    ->helperText('Versi putih untuk header dan footer biru.'),
                MediaPicker::make('site.favicon', 'image', allowSvg: true)->label('Favicon')->helperText('Persegi, minimal 512 × 512 px.'),
            ]),
            Section::make('Kontak')->columns(2)->schema([
                Textarea::make('contact.address')->label('Alamat')->rows(2)->maxLength(300)->columnSpanFull(),
                TextInput::make('contact.email')->label('Email')->email()->maxLength(160)
                    ->helperText('Juga menerima notifikasi pesan dari formulir Kontak.'),
                TextInput::make('contact.phone')->label('Telepon (tampilan)')->maxLength(40)->placeholder('+62 853-2600-4282'),
                TextInput::make('contact.whatsapp')->label('Nomor WhatsApp')->maxLength(20)->regex('/^62\d{8,13}$/')
                    ->helperText('Format internasional tanpa + atau spasi, mis. 6285326004282.'),
                TextInput::make('contact.whatsapp_message')->label('Pesan pembuka WhatsApp')->maxLength(200),
                TextInput::make('contact.hours')->label('Jam operasional')->maxLength(120)->placeholder('Senin–Jumat, 08.00–16.00')
                    ->helperText('Kosongkan bila belum pasti; tidak ditampilkan.'),
                Toggle::make('contact.whatsapp_floating')->label('Tampilkan tombol WhatsApp mengambang')->inline(false),
                Textarea::make('contact.map_embed')->label('URL embed Google Maps')->rows(2)->maxLength(1000)->columnSpanFull()
                    ->regex('~^https://(www\.)?google\.com/maps/embed\?~')
                    ->helperText('Google Maps > Bagikan > Sematkan peta > salin hanya isi src="...". Kosong = tombol "Buka di Google Maps".'),
            ]),
            Section::make('Media sosial')->description('Hanya akun yang diisi yang tampil di footer dan halaman Kontak.')->columns(2)->schema([
                TextInput::make('social.instagram')->label('Instagram')->url()->maxLength(255)->placeholder('https://instagram.com/...'),
                TextInput::make('social.youtube')->label('YouTube')->url()->maxLength(255),
                TextInput::make('social.tiktok')->label('TikTok')->url()->maxLength(255),
                TextInput::make('social.facebook')->label('Facebook')->url()->maxLength(255),
                TextInput::make('social.linkedin')->label('LinkedIn')->url()->maxLength(255),
            ]),
            Section::make('SEO & analitik')->columns(2)->schema([
                TextInput::make('seo.default_title')->label('Judul default')->maxLength(70)->columnSpanFull(),
                Textarea::make('seo.default_description')->label('Deskripsi default')->rows(2)->maxLength(300)->columnSpanFull(),
                MediaPicker::make('seo.og_image', 'image')->label('Gambar default saat dibagikan')->helperText('1200 × 630 px.'),
                TextInput::make('analytics.ga_id')->label('ID Google Analytics 4')->maxLength(20)->regex('/^G-[A-Z0-9]{4,16}$/')
                    ->placeholder('G-XXXXXXXXXX')->helperText('Kosong = tanpa analitik.'),
            ]),
            Section::make('Mode perawatan')->schema([
                Toggle::make('site.maintenance')->label('Aktifkan mode perawatan')
                    ->helperText('Pengunjung melihat halaman "Sedang dalam perawatan". Admin yang login tetap melihat situs.'),
            ]),
        ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])->id('form')->livewireSubmitHandler('save')
                ->footer([Actions::make([Action::make('save')->label('Simpan pengaturan')->submit('save')->keyBindings(['mod+s'])])->sticky()]),
        ]);
    }

    public function save(): void
    {
        $data = Arr::dot($this->form->getState());
        app(SettingsRepository::class)->setMany($data);

        Notification::make()->success()->title('Pengaturan disimpan')->send();
    }
}
