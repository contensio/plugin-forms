@extends(config('contensio-forms.public_layout', 'contensio::public.layout'))
@section('title', $form->title)

@section('content')
<div style="max-width:640px;margin:0 auto;">
    @include('contensio-forms::partials.form-render', ['form' => $form])
</div>
@endsection
