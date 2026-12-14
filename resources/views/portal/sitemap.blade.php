<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ route('home') }}</loc>
        <changefreq>hourly</changefreq>
        <priority>1.0</priority>
    </url>
    <url><loc>{{ route('portal.contact') }}</loc><changefreq>monthly</changefreq><priority>0.6</priority></url>
    <url><loc>{{ route('portal.advertise') }}</loc><changefreq>monthly</changefreq><priority>0.6</priority></url>
    <url><loc>{{ route('portal.careers') }}</loc><changefreq>weekly</changefreq><priority>0.7</priority></url>
    <url><loc>{{ route('portal.privacy') }}</loc><changefreq>yearly</changefreq><priority>0.4</priority></url>
    <url><loc>{{ route('portal.terms') }}</loc><changefreq>yearly</changefreq><priority>0.4</priority></url>
    @foreach($categories as $category)
        <url>
            <loc>{{ route('portal.category', $category->slug) }}</loc>
            <lastmod>{{ $category->updated_at?->toAtomString() }}</lastmod>
            <changefreq>daily</changefreq>
            <priority>0.8</priority>
        </url>
    @endforeach
    @foreach($articles as $article)
        <url>
            <loc>{{ route('portal.article', $article->slug) }}</loc>
            <lastmod>{{ ($article->updated_at ?? $article->published_at)?->toAtomString() }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.9</priority>
        </url>
    @endforeach
    @foreach($authors as $author)
        <url>
            <loc>{{ route('portal.author', $author) }}</loc>
            <lastmod>{{ $author->updated_at?->toAtomString() }}</lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.5</priority>
        </url>
    @endforeach
</urlset>
