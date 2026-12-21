<?php

namespace Tests\Feature;

use App\Support\VideoEmbed;
use Tests\TestCase;

class VideoPortfolioTest extends TestCase
{
    public function test_page_loads_and_is_linked_in_nav(): void
    {
        $this->get('/video-editing-portfolio')->assertOk()
            ->assertSee('Cinematic Listing Videos')
            ->assertSee('videos/portfolio/cinematic-listing-spotlight.mp4', false);
        $this->get('/')->assertSee('/video-editing-portfolio', false);
        $this->get('/sitemap.xml')->assertSee('/video-editing-portfolio', false);
    }

    public function test_empty_portfolio_hides_gallery(): void
    {
        config(['video-portfolio.videos' => []]);

        $this->get('/video-editing-portfolio')->assertDontSee('id="work"', false)->assertSee('Want to See Samples?');
    }

    public function test_videos_render_as_players_with_filters(): void
    {
        config([
            'video-portfolio.videos' => [
                ['title' => 'Lake House Tour', 'category' => 'listing', 'url' => 'https://www.youtube.com/watch?v=abcdefghijk'],
                ['title' => 'Aerial Lot', 'category' => 'drone', 'url' => 'https://drive.google.com/file/d/FILE123/view?usp=sharing'],
            ],
        ]);

        $this->get('/video-editing-portfolio')
            ->assertSee('Lake House Tour')
            ->assertSee('https://www.youtube-nocookie.com/embed/abcdefghijk', false)
            ->assertSee('https://drive.google.com/file/d/FILE123/preview', false)
            ->assertSee('Drone &amp; Aerial', false)
            ->assertDontSee('Agent Branding');
    }

    public function test_no_client_branded_videos_are_listed(): void
    {
        $html = $this->get('/video-editing-portfolio')->getContent();

        // Original uploads that show client branding; trimmed copies are served instead.
        foreach (['1z4RtfeX0_MtB5CeTePJbmVIRIG0bLyOb', '12Q8l4xkJVXXVY1XM68Xk0V8ePm_jILZd', '1W04rIsPDMusM6iN1Gv-ekwsb0y9Z40C6', '1KSO3pxyX0UGvnrNiJOnbfrSxqm9USbmL', '163tI4WmVCLc-fhbJK9U3lm9MwBYcdTcY', '1fSo3bKXld2efdiEoac6dACpd8ZwWiCme', '1bE82yCIo5x2qouAysgK4_BPihcNxWYKB', '1sLP0tiLmx39qPCQsJfoKpBnc0-QB2AH3', '1sQVDgusn8FrKNaT1zxGrR7n0nrW2JlSj', '1ctPDE38-OkbkpOOkIqa_eKBspZeoRgk5'] as $id) {
            $this->assertStringNotContainsString($id, $html);
        }
        $this->assertStringNotContainsString('talking-head', $html);
        $this->assertStringContainsString('videos/portfolio/service-area.mp4', $html);
    }

    public function test_editor_demo_shows_on_video_pages(): void
    {
        $this->get('/video-editing-portfolio')->assertSee('data-editor-demo', false)->assertSee('videos/editor/editor-preview.mp4', false);
        $this->get('/services/video-editing')->assertSee('data-editor-demo', false);
        $this->get('/services/crm-management')->assertDontSee('data-editor-demo', false);
    }

    public function test_share_links_become_embed_urls(): void
    {
        $this->assertSame('https://www.youtube-nocookie.com/embed/abcdefghijk?rel=0', VideoEmbed::url('https://youtu.be/abcdefghijk'));
        $this->assertSame('https://www.youtube-nocookie.com/embed/abcdefghijk?rel=0', VideoEmbed::url('https://www.youtube.com/shorts/abcdefghijk'));
        $this->assertSame('https://player.vimeo.com/video/123456', VideoEmbed::url('https://vimeo.com/123456'));
        $this->assertSame('https://drive.google.com/file/d/AbC_1-2/preview', VideoEmbed::url('https://drive.google.com/file/d/AbC_1-2/view'));
        $this->assertNull(VideoEmbed::url('https://example.com/video'));
        $this->assertSame('https://drive.google.com/thumbnail?id=AbC_1-2&sz=w800', VideoEmbed::thumbnail('https://drive.google.com/file/d/AbC_1-2/view'));
    }
}
