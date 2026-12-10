<?php

namespace Tests\Unit;

use App\Models\Project;
use App\Support\RichText;
use App\Support\SvgSanitizer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class SanitizerTest extends TestCase
{
    use RefreshDatabase;

    public function test_rich_text_strips_scripts_and_event_handlers(): void
    {
        $clean = RichText::clean('<p onclick="x()">Halo <strong>dunia</strong><script>alert(1)</script><a href="javascript:alert(1)">x</a><img src=x onerror=y></p>');

        $this->assertStringContainsString('<strong>dunia</strong>', $clean);
        $this->assertStringNotContainsString('script', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('javascript', $clean);
        $this->assertStringNotContainsString('<img', $clean);
    }

    public function test_rich_text_is_cleaned_on_model_save(): void
    {
        $project = Project::factory()->create(['body' => '<p>Isi</p><script>alert(1)</script>']);

        $this->assertSame('<p>Isi</p>', $project->fresh()->body);
    }

    public function test_svg_sanitizer_removes_dangerous_parts(): void
    {
        $svg = (new SvgSanitizer)->sanitize('<svg xmlns="http://www.w3.org/2000/svg"><foreignObject><div>x</div></foreignObject>'
            .'<a href="javascript:alert(1)"><circle r="4"/></a><use href="http://evil.test/x.svg#a"/><path d="M0 0h4" onmouseover="x()"/></svg>');

        $this->assertStringNotContainsString('foreignObject', $svg);
        $this->assertStringNotContainsString('javascript', $svg);
        $this->assertStringNotContainsString('evil.test', $svg);
        $this->assertStringNotContainsString('onmouseover', $svg);
        $this->assertStringContainsString('<path d="M0 0h4"', $svg);
    }

    public function test_svg_with_entities_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new SvgSanitizer)->sanitize('<!DOCTYPE svg [<!ENTITY x SYSTEM "file:///etc/passwd">]><svg>&x;</svg>');
    }
}
