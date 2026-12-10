<?php

namespace App\Filament\Resources\Projects;

use App\Enums\ProgressStage;
use App\Enums\ProjectStatus;
use App\Filament\Forms\MediaPicker;
use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\Pages\ListProjects;
use App\Filament\Resources\Projects\RelationManagers\UpdatesRelationManager;
use App\Models\Project;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use UnitEnum;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFilm;

    protected static string|UnitEnum|null $navigationGroup = 'Konten';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'portofolio';

    protected static ?string $pluralModelLabel = 'Portofolio';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        $ongoing = fn (Get $get) => ($get('status') instanceof ProjectStatus ? $get('status')->value : $get('status')) === ProjectStatus::Ongoing->value;
        $rich = [['bold', 'italic', 'link'], ['h3', 'bulletList', 'orderedList'], ['undo', 'redo']];

        return $schema->components([
            Tabs::make()->persistTabInQueryString()->columnSpanFull()->tabs([
                Tab::make('Info')->icon(Heroicon::OutlinedInformationCircle)->columns(2)->schema([
                    TextInput::make('title')->label('Judul')->required()->maxLength(255)->live(onBlur: true)
                        ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                    TextInput::make('slug')->label('Slug (alamat halaman)')->required()->alphaDash()->maxLength(255)->unique(ignoreRecord: true)
                        ->prefix('/portfolio/'),
                    Select::make('client_id')->label('Klien')->relationship('client', 'name')->searchable()->preload()
                        ->createOptionForm([TextInput::make('name')->label('Nama klien')->required()->maxLength(120)]),
                    Select::make('category_id')->label('Kategori')->relationship('category', 'name')->preload()
                        ->createOptionForm([
                            TextInput::make('name')->label('Nama')->required()->maxLength(80),
                            TextInput::make('slug')->label('Slug')->required()->alphaDash()->maxLength(80)->unique('categories', 'slug'),
                        ]),
                    TextInput::make('year')->label('Tahun')->numeric()->minValue(2000)->maxValue((int) date('Y') + 1),
                    Select::make('status')->label('Status')->options(ProjectStatus::options())->required()->live()
                        ->default(ProjectStatus::Draft->value)
                        ->helperText('Draf tidak tampil di situs. "Sedang Berjalan" membuka tab Progres.'),
                    Textarea::make('summary')->label('Ringkasan')->rows(2)->maxLength(300)->columnSpanFull()
                        ->helperText('Tampil di kartu portofolio dan sebagai deskripsi Google bila Deskripsi SEO kosong.'),
                    RichEditor::make('body')->label('Cerita proyek')->toolbarButtons($rich)->columnSpanFull(),
                    RichEditor::make('scope')->label('Lingkup pekerjaan')->toolbarButtons($rich),
                    RichEditor::make('credits')->label('Kredit')->toolbarButtons($rich),
                    Grid::make(4)->columnSpanFull()->schema([
                        Toggle::make('is_visible')->label('Tampil di situs')->default(true),
                        Toggle::make('is_featured')->label('Unggulan di Beranda'),
                        Toggle::make('show_on_home')->label('Proyek berjalan di Beranda')->visible($ongoing),
                        DateTimePicker::make('published_at')->label('Tanggal terbit')->native(false)->seconds(false),
                    ]),
                ]),
                Tab::make('Media')->icon(Heroicon::OutlinedPhoto)->schema([
                    MediaPicker::make('cover_media_id', 'image')->label('Cover')->helperText('Gambar kartu portofolio. Rasio 4:3 atau 16:9.'),
                    MediaPicker::make('main_media_id', 'video')->label('Video utama')->helperText('Tampil besar di halaman detail. Video unggahan perlu poster (atur di Pustaka Media).'),
                    Repeater::make('galleryItems')->label('Galeri')->relationship('galleryItems')->orderColumn('sort_order')->reorderable()
                        ->grid(2)->addActionLabel('Tambah ke galeri')->defaultItems(0)
                        ->schema([MediaPicker::make('media_id')->hiddenLabel()->required()]),
                ]),
                Tab::make('Progres')->icon(Heroicon::OutlinedChartBar)->visible($ongoing)->schema([
                    Group::make()->relationship('progress')->columns(2)->schema([
                        TextInput::make('percent')->label('Progres (%)')->numeric()->minValue(0)->maxValue(100)->default(0)->required()->suffix('%'),
                        Select::make('stage')->label('Tahap')->options(ProgressStage::options())->default(ProgressStage::PreProduction->value)->required(),
                        DatePicker::make('started_at')->label('Mulai')->native(false),
                        DatePicker::make('target_at')->label('Target selesai')->native(false)->afterOrEqual('started_at'),
                        Toggle::make('hide_client')->label('Sembunyikan nama klien di situs'),
                        Toggle::make('hide_percent')->label('Sembunyikan angka persen (hanya tahap)'),
                    ]),
                    Text::make('Catatan progres per tanggal diisi di tabel "Pembaruan progres" di bawah form setelah disimpan.'),
                ]),
                Tab::make('SEO')->icon(Heroicon::OutlinedMagnifyingGlass)->schema([
                    TextInput::make('meta_title')->label('Judul SEO')->maxLength(70)->helperText('Kosongkan untuk memakai judul proyek.'),
                    Textarea::make('meta_description')->label('Deskripsi SEO')->rows(2)->maxLength(300),
                    MediaPicker::make('og_image_id', 'image')->label('Gambar saat dibagikan')->helperText('Kosongkan untuk memakai cover.'),
                ]),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            // Satu query per relasi, bukan per baris (klien, sampul, media utama, progres).
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['client', 'cover', 'mainMedia', 'progress', 'category']))
            ->reorderable('sort_order')->defaultSort('sort_order')
            ->columns([
                ImageColumn::make('cover')->label('')->getStateUsing(fn (Project $r) => $r->cardMedia()?->previewUrl(400))->imageHeight(44)->imageWidth(66)
                    ->extraImgAttributes(['style' => 'object-fit:cover;border-radius:6px']),
                TextColumn::make('title')->label('Judul')->searchable()->weight('medium')
                    ->description(fn (Project $r) => collect([$r->client?->name, $r->year])->filter()->implode(' · ')),
                TextColumn::make('category.name')->label('Kategori')->toggleable(),
                TextColumn::make('status')->label('Status')->badge()
                    ->formatStateUsing(fn (ProjectStatus $state, Project $r) => $state->label().($state === ProjectStatus::Ongoing && $r->progress ? ' · '.$r->progress->percent.'%' : ''))
                    ->color(fn (ProjectStatus $state) => match ($state) {
                        ProjectStatus::Draft => 'gray', ProjectStatus::Ongoing => 'warning', ProjectStatus::Completed => 'success',
                    }),
                ToggleColumn::make('is_visible')->label('Tampil'),
                ToggleColumn::make('is_featured')->label('Unggulan'),
            ])
            ->filters([
                SelectFilter::make('status')->label('Status')->options(ProjectStatus::options()),
                SelectFilter::make('category_id')->label('Kategori')->relationship('category', 'name'),
            ])
            ->recordActions([
                self::markCompletedAction(),
                Action::make('preview')->label('Pratinjau')->icon(Heroicon::OutlinedEye)->color('gray')->iconButton()
                    ->url(fn (Project $r) => route('portfolio.show', $r->slug), shouldOpenInNewTab: true),
                EditAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function markCompletedAction(): Action
    {
        return Action::make('markCompleted')->label('Tandai Selesai')->icon(Heroicon::OutlinedCheckCircle)->color('success')
            ->visible(fn (Project $record) => $record->isOngoing())
            ->requiresConfirmation()
            ->modalDescription('Status menjadi Selesai, progres 100%, dan proyek pindah ke portofolio selesai.')
            ->action(fn (Project $record) => $record->markCompleted())
            ->successNotificationTitle('Proyek ditandai selesai');
    }

    public static function getRelations(): array
    {
        return [UpdatesRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProjects::route('/'),
            'create' => CreateProject::route('/create'),
            'edit' => EditProject::route('/{record}/edit'),
        ];
    }
}
