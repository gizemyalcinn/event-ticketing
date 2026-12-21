<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Event;
use App\Models\TicketType;
use App\Models\Venue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class EventListTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Monday 21 December 2026, 12:00 in Istanbul (09:00 UTC).
        Carbon::setTestNow(Carbon::parse('2026-12-21 12:00', 'Europe/Istanbul'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function event(string $title, string $startsAt, array $attributes = []): Event
    {
        $start = Carbon::parse($startsAt, 'Europe/Istanbul')->utc();

        return Event::factory()->create($attributes + [
            'title' => $title,
            'starts_at' => $start,
            'ends_at' => $start->copy()->addHours(2),
        ]);
    }

    public function test_home_and_events_show_the_list_to_guests(): void
    {
        $this->event('Gece Konseri', '2026-12-26 20:00');

        $this->get('/')->assertOk()->assertSee('Gece Konseri');
        $this->get('/events')->assertOk()->assertSee('Gece Konseri');
    }

    public function test_drafts_cancelled_and_past_events_are_hidden(): void
    {
        $this->event('Yayında', '2026-12-26 20:00');
        $this->event('Taslak', '2026-12-26 20:00')->update(['status' => 'draft']);
        $this->event('İptal', '2026-12-26 20:00')->update(['status' => 'cancelled']);
        $this->event('Geçmiş', '2026-12-10 20:00');

        $this->get('/')->assertSee('Yayında')->assertDontSee('Taslak')->assertDontSee('İptal')->assertDontSee('Geçmiş');
    }

    public function test_an_event_still_running_is_listed(): void
    {
        // Started an hour ago, ends in an hour.
        $this->event('Şu an sahnede', '2026-12-21 11:00');

        $this->get('/')->assertSee('Şu an sahnede');
    }

    public function test_events_are_sorted_by_start_and_shown_in_istanbul_time(): void
    {
        $this->event('İkinci', '2026-12-27 21:00');
        $this->event('Birinci', '2026-12-26 20:30');

        $this->get('/')
            ->assertSeeInOrder(['Birinci', 'İkinci'])
            ->assertSee('20:30'); // stored as 17:30 UTC
    }

    public function test_text_search_is_case_insensitive(): void
    {
        $this->event('Caz Gecesi', '2026-12-26 20:00');
        $this->event('Tiyatro Akşamı', '2026-12-26 21:00');

        $this->get('/?q=caz')->assertSee('Caz Gecesi')->assertDontSee('Tiyatro Akşamı');
    }

    public function test_category_and_city_filters(): void
    {
        $concert = Category::create(['name' => 'Konser']);
        $ankara = Venue::factory()->create(['city' => 'Ankara']);
        $izmir = Venue::factory()->create(['city' => 'İzmir']);

        $this->event('Ankara Konseri', '2026-12-26 20:00', ['venue_id' => $ankara->id])->categories()->attach($concert);
        $this->event('İzmir Konseri', '2026-12-26 20:00', ['venue_id' => $izmir->id])->categories()->attach($concert);
        $this->event('Ankara Koşusu', '2026-12-26 10:00', ['venue_id' => $ankara->id]);

        $this->get('/?category='.$concert->id)->assertSee('Ankara Konseri')->assertSee('İzmir Konseri')->assertDontSee('Ankara Koşusu');
        $this->get('/?city=Ankara')->assertSee('Ankara Konseri')->assertSee('Ankara Koşusu')->assertDontSee('İzmir Konseri');
        $this->get('/?category='.$concert->id.'&city=Ankara')->assertSee('Ankara Konseri')->assertDontSee('Ankara Koşusu');
    }

    public function test_city_filter_lists_every_province(): void
    {
        $ankara = Venue::factory()->create(['city' => 'Ankara']);
        $district = Venue::factory()->create(['city' => 'Bodrum']);
        $this->event('Ankara Konseri', '2026-12-26 20:00', ['venue_id' => $ankara->id]);

        $cities = $this->get('/')->assertOk()->viewData('cities');

        // All 81 provinces in Turkish order, then a venue city outside the list.
        $this->assertCount(82, $cities);
        $this->assertSame(['Adana', 'Zonguldak', 'Bodrum'], [$cities[0], $cities[80], $cities[81]]);
        $this->assertLessThan(array_search('İstanbul', $cities), array_search('Isparta', $cities));

        // A province with no events is a valid choice that shows the empty state.
        $this->get('/?city=Zonguldak')->assertOk()->assertDontSee('Ankara Konseri')->assertSee(__('No events match these filters.'));
    }

    public function test_date_presets(): void
    {
        $this->event('Bu akşam', '2026-12-21 20:00');
        $this->event('Cumartesi', '2026-12-26 20:00');
        $this->event('Ay sonu', '2026-12-30 20:00');
        $this->event('Gelecek ay', '2027-01-15 20:00');

        $this->get('/?when=today')->assertSee('Bu akşam')->assertDontSee('Cumartesi');
        $this->get('/?when=weekend')->assertSee('Cumartesi')->assertDontSee('Bu akşam')->assertDontSee('Ay sonu');
        $this->get('/?when=week')->assertSee('Bu akşam')->assertSee('Cumartesi')->assertDontSee('Ay sonu');
        $this->get('/?when=month')->assertSee('Ay sonu')->assertDontSee('Gelecek ay');
    }

    public function test_invalid_filters_are_rejected(): void
    {
        $this->get('/?when=yesterday')->assertSessionHasErrors('when');
        $this->get('/?category=999')->assertSessionHasErrors('category');
    }

    public function test_lowest_ticket_price_is_shown_in_lira(): void
    {
        $event = $this->event('Fiyatlı', '2026-12-26 20:00');
        TicketType::factory()->create(['event_id' => $event->id, 'price' => 45000]);
        TicketType::factory()->create(['event_id' => $event->id, 'price' => 17550]);

        $this->event('Fiyatsız', '2026-12-27 20:00');

        $this->get('/')->assertSee('₺175,50')->assertSee('Henüz satışta değil');
    }

    public function test_empty_result_offers_to_clear_filters(): void
    {
        $this->get('/?q=hiçyok')->assertSee('Bu filtrelere uyan etkinlik yok.')->assertSee('Filtreleri temizle');
    }
}
