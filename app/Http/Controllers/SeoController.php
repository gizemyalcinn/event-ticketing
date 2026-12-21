<?php

namespace App\Http\Controllers;

use App\Services\EventCatalog;
use Illuminate\Http\Response;

/**
 * robots.txt and sitemap.xml: what search engines may crawl, and the pages worth listing.
 * Both are routes, not static files, so they carry the site's own address on any host.
 */
class SeoController extends Controller
{
    public function __construct(private EventCatalog $catalog) {}

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            // Personal and staff pages; they also send "noindex".
            'Disallow: /organizer',
            'Disallow: /admin',
            'Disallow: /orders',
            'Disallow: /tickets',
            'Disallow: /api',
            '',
            'Sitemap: '.route('sitemap'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(): Response
    {
        // Upcoming published events: the same list the home page shows.
        $events = $this->catalog->query([])->get(['events.id', 'events.updated_at']);

        // The XML declaration is added here: its closing tag would end the PHP of a compiled Blade view.
        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".view('seo.sitemap', ['events' => $events])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
