<?php

use App\Mail\AdminLoginOtp;
use App\Mail\SubscriptionConfirmed;
use App\Models\Subscriber;
use App\Models\User;
use Egulias\EmailValidator\Validation\DNSGetRecordWrapper;
use Egulias\EmailValidator\Validation\DNSRecords;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Mail\SendQueuedMailable;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

beforeEach(function () {
    config([
        'queue.default' => 'database',
        'queue.connections.database.queue' => 'default',
        'mail.default' => 'array',
        'mail.from.address' => 'sender@example.test',
        'mail.admin_otp_email' => null,
    ]);
});

test('subscription and resubscription queue confirmation emails for the general worker', function () {
    $dns = $this->mock(DNSGetRecordWrapper::class);
    $dns->shouldReceive('getRecords')->with('example.test', DNS_MX)->twice()
        ->andReturn(new DNSRecords([['type' => 'MX', 'target' => 'mx.example.test']]));

    $email = 'reader@example.test';
    $transport = Mail::mailer('array')->getSymfonyTransport();

    $this->from(route('blog.index'))->post(route('blog.subscribe'), ['email' => $email])
        ->assertRedirect(route('blog.index'))
        ->assertSessionHas('subscribed', 'You have successfully subscribed!');

    $subscriber = Subscriber::where('email', $email)->firstOrFail();
    $this->assertDatabaseCount('jobs', 1);

    $this->post(route('blog.subscribe'), ['email' => $email])
        ->assertSessionHas('subscribed', 'You are already subscribed!');
    $this->assertDatabaseCount('jobs', 1);
    $dns->shouldHaveReceived('getRecords')->once();

    $subscriber->update(['unsubscribed_at' => now()]);
    $this->post(route('blog.subscribe'), ['email' => $email])
        ->assertSessionHas('subscribed', 'Welcome back! You have fully resubscribed.');

    expect($subscriber->fresh()->unsubscribed_at)->toBeNull();
    expect($transport->messages())->toBeEmpty();
    expect(DB::table('jobs')->pluck('queue')->all())->toBe(['default', 'default']);

    $this->artisan('queue:work', ['connection' => 'database', '--queue' => 'default', '--once' => true])->assertExitCode(0);
    $this->artisan('queue:work', ['connection' => 'database', '--queue' => 'default', '--once' => true])->assertExitCode(0);

    $this->assertDatabaseCount('jobs', 0);
    expect($transport->messages())->toHaveCount(2);
});

test('new subscriptions and resubscriptions require a usable MX record', function (DNSRecords $records) {
    $this->mock(DNSGetRecordWrapper::class)
        ->shouldReceive('getRecords')->with('example.test', DNS_MX)->twice()
        ->andReturn($records);

    $email = 'reader@example.test';

    $this->from(route('blog.index'))->post(route('blog.subscribe'), ['email' => $email])
        ->assertRedirect(route('blog.index'))
        ->assertSessionHasErrors('email');

    $this->assertDatabaseCount('subscribers', 0);
    $this->assertDatabaseCount('jobs', 0);

    $subscriber = Subscriber::create(['email' => $email, 'unsubscribed_at' => now()]);

    $this->post(route('blog.subscribe'), ['email' => $email])
        ->assertSessionHasErrors('email');

    expect($subscriber->fresh()->unsubscribed_at)->not->toBeNull();
    $this->assertDatabaseCount('jobs', 0);
})->with([
    'no MX record' => [new DNSRecords([])],
    'only an address record' => [new DNSRecords([['type' => 'A', 'ip' => '192.0.2.1']])],
    'null MX record' => [new DNSRecords([['type' => 'MX', 'target' => '.']])],
    'DNS lookup error' => [new DNSRecords([], true)],
]);

test('admin login queues an encrypted OTP ahead of pending subscription emails', function () {
    $user = User::factory()->create();
    $subscriber = Subscriber::create(['email' => 'reader@example.test']);
    $recipient = 'otp@example.test';
    config(['mail.admin_otp_email' => $recipient]);
    $transport = Mail::mailer('array')->getSymfonyTransport();

    Mail::to($subscriber->email)->queue(new SubscriptionConfirmed($subscriber));

    $this->post(route('admin.login.post'), ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('admin.otp'))
        ->assertSessionHas('admin_otp_user_id', $user->id);

    $this->assertGuest();
    $otp = (string) session('admin_otp');
    $expiresAt = session('admin_otp_expires_at');
    expect($otp)->toMatch('/^\d{6}$/');
    expect($transport->messages())->toBeEmpty();

    $payload = json_decode(DB::table('jobs')->where('queue', 'high')->value('payload'), true, flags: JSON_THROW_ON_ERROR);
    $job = unserialize(Crypt::decrypt($payload['data']['command']));

    expect($job)->toBeInstanceOf(SendQueuedMailable::class);
    expect($job->mailable)->toBeInstanceOf(AdminLoginOtp::class);
    expect($job->mailable->otp)->toBe($otp);
    expect($payload['retryUntil'])->toBe($expiresAt->getTimestamp());

    $this->artisan('queue:work', ['connection' => 'database', '--queue' => 'high,default', '--once' => true])->assertExitCode(0);

    expect($transport->messages())->toHaveCount(1);
    expect($transport->messages()->first()->getOriginalMessage()->getTo()[0]->getAddress())->toBe($recipient);
    expect(DB::table('jobs')->pluck('queue')->all())->toBe(['default']);

    $this->post(route('admin.otp.verify'), ['otp' => $otp])
        ->assertRedirect(route('admin.posts.index'));
    $this->assertAuthenticatedAs($user);
});

test('the OTP worker skips a code that expired while waiting in the queue', function () {
    $user = User::factory()->create();
    $transport = Mail::mailer('array')->getSymfonyTransport();

    $this->post(route('admin.login.post'), ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('admin.otp'));

    $this->travel(6)->minutes();
    $this->artisan('queue:work', ['connection' => 'database', '--queue' => 'high', '--once' => true])->assertExitCode(0);

    expect($transport->messages())->toBeEmpty();
    $this->assertDatabaseCount('jobs', 0);
    $this->assertDatabaseHas('failed_jobs', ['queue' => 'high']);
    $this->travelBack();
});

test('admin login remains incomplete when queueing an OTP fails', function () {
    $user = User::factory()->create();
    config(['queue.default' => 'unavailable']);

    $this->from(route('admin.login'))->post(route('admin.login.post'), ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('admin.login'))
        ->assertSessionHasErrors('email')
        ->assertSessionMissing('admin_otp');

    $this->assertGuest();
    $this->assertDatabaseCount('jobs', 0);
});
