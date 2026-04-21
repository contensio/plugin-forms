@extends(config('contensio-forms.public_layout', 'contensio::public.layout'))
@section('title', $form->title . ' - Thank You')

@section('content')
<div style="max-width:520px;margin:0 auto;text-align:center;padding:4rem 1rem;">
    <div style="width:64px;height:64px;background:#f0fdf4;border:2px solid #86efac;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;">
        <span style="font-size:2rem;color:#16a34a;">&#10003;</span>
    </div>
    <h1 style="font-size:1.5rem;font-weight:800;color:#111827;margin:0 0 .75rem;">{{ $form->title }}</h1>
    <p style="color:#6b7280;font-size:1rem;line-height:1.6;">{{ $form->success_message ?: 'Thank you! Your submission has been received.' }}</p>
</div>
@endsection
