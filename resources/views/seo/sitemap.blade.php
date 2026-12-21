<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url><loc>{{ route('home') }}</loc><changefreq>daily</changefreq></url>
    @foreach ($events as $event)
        <url><loc>{{ route('events.show', $event) }}</loc><lastmod>{{ $event->updated_at->toAtomString() }}</lastmod></url>
    @endforeach
    <url><loc>{{ route('legal.privacy') }}</loc></url>
    <url><loc>{{ route('legal.terms') }}</loc></url>
</urlset>
