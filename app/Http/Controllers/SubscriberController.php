<?php

namespace App\Http\Controllers;

use App\Mail\SubscriptionConfirmed;
use App\Models\Subscriber;
use Egulias\EmailValidator\Validation\DNSGetRecordWrapper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SubscriberController extends Controller
{
    public function store(Request $request, DNSGetRecordWrapper $dns)
    {
        // Honeypot: bots fill hidden field, humans leave it empty — silently discard
        if ($request->filled('_hp_email')) {
            return back()->with('subscribed', 'You have successfully subscribed!');
        }

        $request->validate([
            'email'    => 'required|email:rfc|max:255',
            '_hp_email' => 'nullable|max:0',
        ]);

        // If subscriber already exists
        $subscriber = Subscriber::where('email', $request->email)->first();

        if ($subscriber && ! $subscriber->unsubscribed_at) {
            return back()->with('subscribed', 'You are already subscribed!');
        }

        // Only check MX records when creating or reactivating a subscription.
        if (! $this->hasMxRecord($request->email, $dns)) {
            return back()
                ->withErrors(['email' => 'That email address does not appear to be deliverable. Please check and try again.'])
                ->withInput();
        }

        if ($subscriber) {
            $subscriber->update(['unsubscribed_at' => null]);

            try {
                Mail::to($request->email)->queue(new SubscriptionConfirmed($subscriber));
            } catch (\Exception $e) {
                logger()->error('Resubscription email could not be queued: ' . $e->getMessage());
            }

            return back()->with('subscribed', 'Welcome back! You have fully resubscribed.');
        }

        $subscriber = Subscriber::create([
            'email' => $request->email,
            'unsubscribed_at' => null,
        ]);

        // Queue the confirmation email so SMTP does not delay the response.
        try {
            Mail::to($request->email)->queue(new SubscriptionConfirmed($subscriber));
        } catch (\Exception $e) {
            // Log the failure but don't break the subscription flow
            logger()->error('Subscription email could not be queued: ' . $e->getMessage());
        }

        return back()->with('subscribed', 'You have successfully subscribed!');
    }

    public function showUnsubscribe(Subscriber $subscriber)
    {
        if ($subscriber->unsubscribed_at) {
            return view('blog.unsubscribed', ['email' => $subscriber->email]);
        }

        return view('blog.unsubscribe');
    }

    public function destroy(Request $request, Subscriber $subscriber)
    {
        Subscriber::active()->whereKey($subscriber->getKey())->update([
            'unsubscribed_at' => now(),
        ]);

        return redirect()->to($request->fullUrl(), 303);
    }

    private function hasMxRecord(string $email, DNSGetRecordWrapper $dns): bool
    {
        $domain = substr(strrchr($email, '@'), 1);
        $domain = idn_to_ascii($domain, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46);

        if ($domain === false) {
            return false;
        }

        $records = $dns->getRecords($domain, DNS_MX);

        return ! $records->withError() && collect($records->getRecords())->contains(
            fn (array $record) => ($record['type'] ?? null) === 'MX'
                && ! empty($record['target'])
                && $record['target'] !== '.'
        );
    }
}

