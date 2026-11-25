@extends('emails.layout', [
    'heading' => 'Welcome to Field Notes.',
    'label' => 'Subscription confirmed',
    'preview' => 'You’re on the list for new essays from Sourav’s workbench.',
    'actionUrl' => route('blog.index').'#writing',
    'actionLabel' => 'Explore the writing',
])

@section('body')
    <p style="margin:0 0 16px; font:18px/28px Georgia,serif; color:#363a30;">Thanks for reading along. When I publish an essay about building software or designing for the web, I’ll send it straight to your inbox.</p>
    <img src="{{ asset('images/mail-notebook.jpg') }}" width="240" alt="An open notebook with interface sketches and an orange pencil." style="display:block; width:240px; max-width:100%; height:auto; border:0;">
    <p style="margin:18px 0 0; font:16px/24px Georgia,serif; color:#363a30;">See you in the next entry,<br>{{ config('site.author.first_name') }}</p>
@endsection
