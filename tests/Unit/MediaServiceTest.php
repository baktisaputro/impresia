<?php

namespace Tests\Unit;

use App\Models\Client;
use App\Models\Media;
use App\Services\MediaService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class MediaServiceTest extends TestCase
{
    use RefreshDatabase;

    private MediaService $service;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->service = app(MediaService::class);
    }

    public static function youtubeUrls(): array
    {
        return [
            ['https://www.youtube.com/watch?v=dQw4w9WgXcQ'],
            ['https://youtube.com/watch?feature=share&v=dQw4w9WgXcQ'],
            ['https://youtu.be/dQw4w9WgXcQ?t=12'],
            ['https://www.youtube.com/shorts/dQw4w9WgXcQ'],
            ['https://www.youtube.com/embed/dQw4w9WgXcQ'],
            ['https://m.youtube.com/watch?v=dQw4w9WgXcQ'],
        ];
    }

    #[DataProvider('youtubeUrls')]
    public function test_parses_youtube_urls_to_nocookie_embed(string $url): void
    {
        $embed = $this->service->parseEmbed($url);

        $this->assertSame('youtube', $embed['embed_provider']);
        $this->assertSame('dQw4w9WgXcQ', $embed['embed_id']);
        $this->assertSame('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ', $embed['embed_url']);
    }

    public function test_parses_vimeo_urls(): void
    {
        foreach (['https://vimeo.com/123456789', 'https://player.vimeo.com/video/123456789', 'https://vimeo.com/channels/staffpicks/123456789'] as $url) {
            $embed = $this->service->parseEmbed($url);
            $this->assertSame('vimeo', $embed['embed_provider'], $url);
            $this->assertSame('123456789', $embed['embed_id'], $url);
        }
    }

    public function test_rejects_non_video_urls(): void
    {
        $this->assertNull($this->service->parseEmbed('https://example.com/watch?v=dQw4w9WgXcQ'));
        $this->assertNull($this->service->parseEmbed('javascript:alert(1)'));
        $this->expectException(InvalidArgumentException::class);
        $this->service->fromEmbedUrl('https://example.com/video');
    }

    public function test_stores_image_reads_dimensions_and_builds_webp_variants(): void
    {
        $path = $this->jpeg(1000, 500);

        $media = $this->service->store($path, ['alt' => 'Uji']);
        $media->refresh(); // job antrian berjalan sinkron di tes

        $this->assertSame(1000, $media->width);
        $this->assertSame(500, $media->height);
        $this->assertSame([400, 800, 1000], array_map('intval', array_keys($media->conversions)));
        foreach ($media->conversions as $file) {
            Storage::disk('public')->assertExists($file);
        }
        $this->assertStringContainsString('400w', $media->srcset());
    }

    public function test_rejects_php_disguised_as_jpeg(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'x').'.jpg';
        file_put_contents($path, "<?php system(\$_GET['c']); ?>");

        $this->expectException(InvalidArgumentException::class);
        $this->service->store($path);
    }

    public function test_svg_only_allowed_for_logo_and_is_sanitized(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'x');
        file_put_contents($path, '<svg xmlns="http://www.w3.org/2000/svg" onload="alert(1)"><script>alert(2)</script><rect width="10" height="10" fill="red"/></svg>');

        try {
            $this->service->store($path);
            $this->fail('SVG harus ditolak tanpa izin logo');
        } catch (InvalidArgumentException) {
        }

        $media = $this->service->store($path, [], allowSvg: true);
        $svg = Storage::disk('public')->get($media->path);
        $this->assertStringNotContainsString('script', $svg);
        $this->assertStringNotContainsString('onload', $svg);
        $this->assertStringContainsString('<rect', $svg);
    }

    public function test_usage_detection(): void
    {
        $media = Media::factory()->create();
        $this->assertFalse($media->isUsed());

        Client::factory()->create(['logo_media_id' => $media->id]);
        $this->assertTrue($media->isUsed());
        $this->assertStringContainsString('logo klien', $media->usageLabel());
    }

    private function jpeg(int $w, int $h): string
    {
        $img = imagecreatetruecolor($w, $h);
        imagefill($img, 0, 0, imagecolorallocate($img, 0, 71, 171));
        $path = tempnam(sys_get_temp_dir(), 'img').'.jpg';
        imagejpeg($img, $path, 85);

        return $path;
    }
}
