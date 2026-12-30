<?php

namespace Tests\Feature;

use Tests\TestCase;

class SitePagesTest extends TestCase
{
    public function test_new_pages_load_and_are_linked(): void
    {
        $this->get('/pricing')->assertOk()->assertSee('Simple Plans. No Long Contracts.');
        $this->get('/case-studies')->assertOk()->assertSee('5 Hours to 18 Minutes');
        $this->get('/reviews')->assertOk()->assertSee('Shane Paiz');
        $this->get('/trust-and-security')->assertOk()->assertSee('No shared passwords');

        $this->get('/')
            ->assertSee('/pricing', false)
            ->assertSee('/case-studies', false)
            ->assertSee('/reviews', false)
            ->assertSee('/trust-and-security', false);
    }

    public function test_inside_page_covers_every_service_and_is_linked(): void
    {
        $page = $this->get('/inside-clouddextra')->assertOk()->assertSee('A day in the life of your VA');
        foreach (config('real-estate-services') as $slug => $service) {
            $page->assertSee(route('services.show', $slug), false)->assertSee($service['title']);
        }

        $this->get('/about')->assertSee('/inside-clouddextra', false);
        $this->get('/sitemap.xml')->assertSee('/inside-clouddextra', false);
    }

    public function test_inside_page_gallery_only_shows_real_photos(): void
    {
        $this->get('/inside-clouddextra')->assertDontSee('One office, one team');

        config(['site.office.gallery' => [['photo' => 'Images/office/team.jpg', 'caption' => 'The team together']]]);
        $this->get('/inside-clouddextra')->assertSee('One office, one team')->assertSee('Images/office/team.jpg', false);
    }

    public function test_homepage_shows_two_testimonials_and_reviews_page_shows_all(): void
    {
        $home = $this->get('/')->assertOk()->getContent();
        $reviews = $this->get('/reviews')->assertOk()->getContent();

        foreach (config('testimonials') as $i => $t) {
            $this->assertSame($i < 2 ? 1 : 0, substr_count($home, $t['quote']), $t['name'] . ' on the homepage');
            $this->assertSame(1, substr_count($reviews, $t['quote']), $t['name'] . ' on the reviews page');
        }
    }

    public function test_unpriced_plans_show_custom_quote(): void
    {
        config(['site.pricing.plans.0.price' => null]);
        $this->get('/pricing')->assertSee('Custom quote');

        config(['site.pricing.plans.0.price' => '$999']);
        $this->get('/pricing')->assertSee('$999');
    }

    public function test_booking_link_is_used_when_set(): void
    {
        $this->get('/contact')->assertDontSee('See available times');

        config(['site.booking_url' => 'https://calendly.com/example/15min']);
        $this->get('/contact')->assertSee('See available times')->assertSee('https://calendly.com/example/15min', false);
        $this->get('/')->assertSee('https://calendly.com/example/15min', false);
    }

    public function test_office_hours_show_time_zone_when_set(): void
    {
        config(['site.office_hours.timezone' => 'Eastern Time (ET)']);
        $this->get('/contact')->assertSee('9:00 AM to 6:00 PM Eastern Time (ET)');
    }

    public function test_about_page_drops_hosting_claims(): void
    {
        $this->get('/about')->assertOk()
            ->assertDontSee('Server Uptime')
            ->assertDontSee('99.9%')
            ->assertSee('Who Works on Your Account');
    }

    public function test_about_page_does_not_name_the_team_location(): void
    {
        $this->get('/about')->assertOk()
            ->assertDontSee('Islamabad')
            ->assertDontSee('Pakistan')
            ->assertSee('Our Story')
            ->assertSee('Our assistants work remotely');
    }

    public function test_sitemap_lists_new_pages(): void
    {
        $this->get('/sitemap.xml')
            ->assertSee('/pricing', false)
            ->assertSee('/case-studies', false)
            ->assertSee('/reviews', false)
            ->assertSee('/trust-and-security', false);
    }

    public function test_structured_data_is_valid_on_every_page(): void
    {
        preg_match_all('#<loc>(.*?)</loc>#', $this->get('/sitemap.xml')->assertOk()->getContent(), $urls);
        $this->assertNotEmpty($urls[1]);

        foreach ($urls[1] as $url) {
            preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $this->get($url)->assertOk()->getContent(), $blocks);
            $this->assertNotEmpty($blocks[1], $url);

            foreach ($blocks[1] as $block) {
                $data = json_decode($block, true);
                $this->assertSame('https://schema.org', $data['@context'] ?? null, $url . ' has broken structured data');
                $this->assertArrayHasKey('@type', $data, $url);
            }
        }
    }

    public function test_homepage_quiz_button_and_modal_share_one_alpine_scope(): void
    {
        $doc = new \DOMDocument();
        @$doc->loadHTML($this->get('/')->assertOk()->getContent());
        $xpath = new \DOMXPath($doc);
        $scope = '//div[contains(@x-data, "isModalOpen")]';

        $this->assertSame(1, $xpath->query($scope . '//button[contains(., "Answer 4 quick questions")]')->length);
        $this->assertSame(1, $xpath->query($scope . '//div[@x-show="isModalOpen"]')->length);
    }

    public function test_homepage_quiz_shows_a_confirmation_after_sending(): void
    {
        $this->get('/')->assertDontSee('We got your answers.');
        $this->withSession(['success' => 'Sent'])->get('/')->assertSee('We got your answers.');
    }
}
