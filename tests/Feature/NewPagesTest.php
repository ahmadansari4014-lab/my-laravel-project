<?php

namespace Tests\Feature;

use App\Models\ContactSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class NewPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_type_and_city_pages_load_and_are_linked(): void
    {
        $sitemap = $this->get('/sitemap.xml');
        $home = $this->get('/');

        foreach (config('client-types') as $slug => $type) {
            $this->get("/for/$slug")->assertOk()->assertSee($type['title']);
            $sitemap->assertSee("/for/$slug", false);
            $home->assertSee("/for/$slug", false);
        }

        foreach (config('states') + config('cities') as $slug => $city) {
            // City pages must stay clear that there is no local office.
            $this->get("/real-estate-virtual-assistant/$slug")->assertOk()
                ->assertSee($city['mls'])
                ->assertSee('do not have an office in ' . $city['city']);
            $sitemap->assertSee("/real-estate-virtual-assistant/$slug", false);
        }

        $this->get('/for/nobody')->assertNotFound();
        $this->get('/real-estate-virtual-assistant/nowhere')->assertNotFound();
    }

    public function test_nationwide_page_links_every_state(): void
    {
        $page = $this->get('/real-estate-virtual-assistant')->assertOk();
        foreach (array_keys(config('states') + config('cities')) as $slug) {
            $page->assertSee("/real-estate-virtual-assistant/$slug", false);
        }
        $this->get('/sitemap.xml')->assertSee(route('all-states') . '</loc>', false);
    }

    public function test_state_pages_show_the_state_rules(): void
    {
        foreach (config('states') as $slug => $state) {
            $this->get("/real-estate-virtual-assistant/$slug")->assertOk()
                ->assertSee('What an assistant can do in ' . $state['city'])
                ->assertSee($state['rules']['source'][1], false);
            $this->get('/')->assertSee("/real-estate-virtual-assistant/$slug", false);
        }

        // Prospecting calls need a license in these states, so they are not offered there.
        foreach (['texas', 'dallas', 'arizona', 'phoenix', 'north-carolina', 'charlotte', 'georgia'] as $slug) {
            $this->get("/real-estate-virtual-assistant/$slug")->assertDontSee('/services/cold-calling', false);
        }
    }

    public function test_sample_work_is_labelled_as_made_up(): void
    {
        $this->get('/sample-work')->assertOk()->assertSee('are made up');
    }

    public function test_referral_page_is_hidden_until_a_reward_is_set(): void
    {
        $this->get('/refer-an-agent')->assertNotFound();
        $this->get('/')->assertDontSee('/refer-an-agent', false);

        config(['site.referral.reward' => 'a test reward']);
        $this->get('/refer-an-agent')->assertOk()->assertSee('a test reward');
        $this->get('/')->assertSee('/refer-an-agent', false);
        $this->get('/contact?offer=referral')->assertSee('I was referred by:');
    }

    public function test_job_application_is_saved(): void
    {
        Mail::shouldReceive('raw')->once();
        $data = ['name' => 'Test Person', 'email' => 'test@example.com', 'location' => 'Test City', 'role' => 'CRM Management', 'experience' => '1 to 3 years', 'about' => 'Test text'];

        $this->post('/join-our-team', $data)->assertSessionHas('success');
        $this->assertSame('Job application', ContactSubmission::sole()->service);

        $this->post('/join-our-team', ['role' => 'Not a role'] + $data)->assertSessionHasErrors('role');
        $this->post('/join-our-team', ['website' => 'spam'] + $data)->assertSessionHas('success');
        $this->assertSame(1, ContactSubmission::count());
    }
}
