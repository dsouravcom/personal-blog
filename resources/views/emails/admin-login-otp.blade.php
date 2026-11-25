@extends('emails.layout', [
    'heading' => 'Your sign-in code',
    'label' => 'Admin sign-in',
    'preview' => 'Use this code to finish signing in to the Field Notes dashboard.',
])

@section('body')
    <p style="margin:0 0 16px; color:#363a30; font:16px/24px Arial,Helvetica,sans-serif;">Enter this code on the admin sign-in screen.</p>
    <p style="margin:0 0 16px; border-left:4px solid #ff643b; background-color:#eae7db; padding:14px 18px; color:#20231d; font:bold 32px/40px 'Courier New',monospace; letter-spacing:4px;">{{ $otp }}</p>
    <p style="margin:0; color:#53574d; font:15px/22px Arial,Helvetica,sans-serif;">The code expires in 5 minutes.</p>
@endsection
