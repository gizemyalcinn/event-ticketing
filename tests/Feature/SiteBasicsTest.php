<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The pages and files every public site needs: error pages, legal pages, search engine files
 * and the tags that describe a page to search results and link previews.
 */
class SiteBasicsTest extends TestCase
{
    use RefreshDatabase;

    public function test_unknown_address_shows_the_404_ticket_in_the_visitors_language(): void
    {
        $this->get('/no-such-page')
            ->assertNotFound()
            ->assertSee('Sayfa bulunamadı')
            ->assertSee('<meta name="robots" content="noindex">', false);

        // The fallback route runs the web middleware, so the language choice is known.
        $this->post('/locale', ['locale' => 'en']);
        $this->get('/no-such-page')->assertNotFound()->assertSee('Page not found');
    }

    public function test_a_missing_event_uses_the_same_404_page(): void
    {
        $this->get('/events/999999')->assertNotFound()->assertSee('Sayfa bulunamadı');
    }

    public function test_a_forbidden_page_shows_the_403_ticket(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.users.index'))
            ->assertForbidden()
            ->assertSee('Erişim yok');
    }

    public function test_privacy_and_terms_pages_are_public_and_linked_from_the_footer(): void
    {
        $this->get(route('legal.privacy'))->assertOk()->assertSee('crowdpleaser-session')->assertSee(route('legal.terms'));
        $this->get(route('legal.terms'))->assertOk()->assertSee('Bu bir demodur');

        $this->get('/')->assertSee(route('legal.privacy'))->assertSee(route('legal.terms'))->assertSee(config('app.repo_url'));
    }

    public function test_robots_txt_keeps_private_areas_out_and_points_to_the_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap: '.route('sitemap'));
    }

    public function test_sitemap_lists_upcoming_published_events_only(): void
    {
        $published = Event::factory()->create();
        $draft = Event::factory()->draft()->create();
        $past = Event::factory()->past()->create();

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<?xml version="1.0" encoding="UTF-8"?>', false)
            ->assertSee(route('events.show', $published))
            ->assertDontSee(route('events.show', $draft))
            ->assertDontSee(route('events.show', $past));
    }

    public function test_pages_carry_a_description_and_link_preview_tags(): void
    {
        $this->get('/')
            ->assertSee('<meta name="description"', false)
            ->assertSee('<meta property="og:image" content="'.asset('og-image.png').'">', false)
            ->assertSee('<link rel="icon" href="'.asset('favicon.svg').'" type="image/svg+xml">', false)
            ->assertDontSee('noindex');

        $event = Event::factory()->create(['description' => 'Gece iki set halinde sürer.']);

        $this->get(route('events.show', $event))
            ->assertSee('<meta property="og:title" content="'.e($event->title).' · crowdpleaser">', false)
            ->assertSee($event->venue->name.', '.$event->venue->city.'. Gece iki set halinde sürer.', false);
    }

    public function test_drafts_and_personal_pages_ask_not_to_be_indexed(): void
    {
        $draft = Event::factory()->draft()->create();

        $this->actingAs($draft->user)
            ->get(route('events.show', $draft))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex">', false);

        $this->get(route('tickets.index'))->assertSee('<meta name="robots" content="noindex">', false);
    }
}
