<?php

use Database\Seeders\PostSeeder;
use Database\Seeders\ReadingPreviewSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the journal renders with an empty archive', function () {
    $this->get('/')->assertOk()->assertSee('No entries yet');
});

test('archive pages retain their own canonical URL', function () {
    $this->seed(PostSeeder::class);

    $this->get('/?page=2&utm_source=test')
        ->assertOk()
        ->assertSee('<link rel="canonical" href="'.url('/').'?page=2">', false);
    $this->get('/?page=99')->assertNotFound();
});

test('the reading preview is discoverable and has article metadata', function () {
    $this->seed(ReadingPreviewSeeder::class);
    $this->seed(ReadingPreviewSeeder::class);
    $url = route('blog.show', 'designing-for-the-long-read');
    $this->assertDatabaseCount('posts', 1);

    $this->get('/')->assertOk()->assertSee($url);
    $this->get('/tags/typography')->assertOk()->assertSee($url);
    $this->get('/search?q=Designing')->assertOk()->assertSee('noindex, follow')->assertSee($url);
    $this->get('/sitemap.xml')->assertOk()->assertSee($url);
    $this->get('/feed')->assertOk()->assertSee($url);

    $response = $this->get($url)->assertOk()->assertSee('id="measure-the-line"', false);
    $document = new DOMDocument();
    $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);
    $xpath = new DOMXPath($document);
    expect(trim($xpath->evaluate('string(//h1)')))->toBe('Designing for the long read');
    expect($xpath->evaluate('string(//link[@rel="canonical"]/@href)'))->toBe($url);
    $schema = [];
    foreach ($xpath->query('//script[@type="application/ld+json"]') as $script) {
        $schema[] = json_decode($script->textContent, true, flags: JSON_THROW_ON_ERROR);
    }
    expect(collect($schema)->firstWhere('@type', 'BlogPosting')['mainEntityOfPage']['@id'])->toBe($url);
});
