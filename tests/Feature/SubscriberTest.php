<?php

use App\Models\Subscriber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;

uses(RefreshDatabase::class);

test('opening or previewing an unsubscribe link leaves the subscriber active', function () {
    $subscriber = Subscriber::create(['email' => 'reader@example.com']);
    $url = URL::signedRoute('blog.unsubscribe', ['subscriber' => $subscriber->id]);

    $this->get($url)
        ->assertOk()
        ->assertSee('Confirm unsubscribe')
        ->assertSee('action="'.$url.'"', false);
    $this->head($url)->assertOk();

    expect($subscriber->fresh()->unsubscribed_at)->toBeNull();
    expect(Subscriber::active()->count())->toBe(1);
});

test('confirming an unsubscribe link sets the timestamp only once', function () {
    $subscriber = Subscriber::create(['email' => 'reader@example.com']);
    $url = URL::signedRoute('blog.unsubscribe', ['subscriber' => $subscriber->id]);

    $this->post($url)->assertStatus(303)->assertRedirect($url);
    $timestamp = $subscriber->fresh()->unsubscribed_at;

    expect($timestamp)->not->toBeNull();
    expect(Subscriber::active()->count())->toBe(0);
    $this->get($url)->assertOk()->assertSee('You’re unsubscribed');

    $this->travel(1)->minutes();
    $this->post($url)->assertStatus(303)->assertRedirect($url);
    expect($subscriber->fresh()->unsubscribed_at->equalTo($timestamp))->toBeTrue();
});

test('unsigned or tampered unsubscribe links cannot change the subscription', function () {
    $subscriber = Subscriber::create(['email' => 'reader@example.com']);
    $url = route('blog.unsubscribe', ['subscriber' => $subscriber->id]);

    $this->get($url)->assertForbidden();
    $this->post($url.'?signature=invalid')->assertForbidden();

    expect($subscriber->fresh()->unsubscribed_at)->toBeNull();
});
