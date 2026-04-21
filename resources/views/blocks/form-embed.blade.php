{{--
    Block type: form-embed
    Config: { "form_id": 1 }
    Renders a form created with the Form Builder plugin inline within any page.
--}}
@php
    $formId = $config['form_id'] ?? null;
    $form = null;
    if ($formId) {
        try {
            $form = \Contensio\Forms\Models\Form::where('id', $formId)
                ->active()
                ->with(['fields' => fn($q) => $q->orderBy('sort_order')])
                ->first();
        } catch (\Throwable) {}
    }
@endphp

@if($form)
    @include('contensio-forms::partials.form-render', ['form' => $form])
@endif
