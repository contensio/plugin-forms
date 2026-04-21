{{-- Reusable form renderer - used by both the public page and the block type embed --}}
<div class="contensio-form" style="border:1px solid #e5e7eb;border-radius:14px;background:#fff;overflow:hidden;">

    <div style="padding:2rem 2rem 1rem;">
        <h2 style="font-size:1.5rem;font-weight:800;color:#111827;margin:0 0 .375rem;">{{ $form->title }}</h2>
        @if($form->description)
            <p style="color:#6b7280;font-size:.9375rem;margin:0;">{{ $form->description }}</p>
        @endif
    </div>

    @if($errors->any())
        <div style="margin:0 2rem 1rem;padding:.75rem 1rem;background:#fef2f2;border:1px solid #fecaca;border-radius:8px;color:#dc2626;font-size:.875rem;">
            <ul style="margin:0;padding-left:1.25rem;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ route('contensio-forms.public.submit', $form->slug) }}" method="POST" style="padding:0 2rem 2rem;">
        @csrf

        {{-- Honeypot --}}
        @if($form->antispam_honeypot)
            <div style="position:absolute;left:-9999px;" aria-hidden="true">
                <input type="text" name="_hp_check" tabindex="-1" autocomplete="off">
            </div>
        @endif

        <div style="display:flex;flex-wrap:wrap;gap:1rem;margin-bottom:1.25rem;">
            @foreach($form->fields as $field)
                @if($field->type === 'divider')
                    <div style="width:100%;height:1px;background:#e5e7eb;margin:.5rem 0;"></div>
                    @continue
                @endif

                @if($field->type === 'heading')
                    <div style="width:100%;">
                        <h3 style="font-size:1.125rem;font-weight:700;color:#111827;margin:.75rem 0 .25rem;">{{ $field->label }}</h3>
                    </div>
                    @continue
                @endif

                @if($field->type === 'paragraph')
                    <div style="width:100%;">
                        <p style="font-size:.9375rem;color:#6b7280;margin:.25rem 0;">{{ $field->label }}</p>
                    </div>
                    @continue
                @endif

                @if($field->type === 'hidden')
                    <input type="hidden" name="{{ $field->name }}" value="{{ $field->options['value'] ?? '' }}">
                    @continue
                @endif

                <div style="width:{{ $field->width === 'half' ? 'calc(50% - .5rem)' : '100%' }};min-width:200px;">
                    @if($field->type !== 'consent')
                        <label style="display:block;font-size:.9375rem;font-weight:600;color:#374151;margin-bottom:.375rem;">
                            {{ $field->label }}
                            @if($field->is_required) <span style="color:#ef4444;">*</span> @endif
                        </label>
                    @endif

                    @if($field->description)
                        <p style="font-size:.8125rem;color:#9ca3af;margin:0 0 .375rem;">{{ $field->description }}</p>
                    @endif

                    @if(in_array($field->type, ['text', 'email', 'url', 'phone', 'number', 'date', 'time']))
                        <input type="{{ $field->type === 'phone' ? 'tel' : $field->type }}"
                               name="{{ $field->name }}"
                               value="{{ old($field->name) }}"
                               placeholder="{{ $field->placeholder }}"
                               {{ $field->is_required ? 'required' : '' }}
                               style="width:100%;border:1px solid {{ $errors->has($field->name) ? '#fca5a5' : '#d1d5db' }};border-radius:8px;padding:.5rem .875rem;font-size:.9375rem;box-sizing:border-box;">
                    @elseif($field->type === 'textarea')
                        <textarea name="{{ $field->name }}" rows="4"
                                  placeholder="{{ $field->placeholder }}"
                                  {{ $field->is_required ? 'required' : '' }}
                                  style="width:100%;border:1px solid {{ $errors->has($field->name) ? '#fca5a5' : '#d1d5db' }};border-radius:8px;padding:.5rem .875rem;font-size:.9375rem;resize:vertical;box-sizing:border-box;">{{ old($field->name) }}</textarea>
                    @elseif($field->type === 'select')
                        <select name="{{ $field->name }}" {{ $field->is_required ? 'required' : '' }}
                                style="width:100%;border:1px solid {{ $errors->has($field->name) ? '#fca5a5' : '#d1d5db' }};border-radius:8px;padding:.5rem .875rem;font-size:.9375rem;background:#fff;box-sizing:border-box;">
                            <option value="">{{ $field->placeholder ?: 'Select...' }}</option>
                            @foreach(($field->options ?? []) as $opt)
                                <option value="{{ $opt }}" {{ old($field->name) === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                    @elseif($field->type === 'radio')
                        <div style="display:flex;flex-direction:column;gap:.5rem;">
                            @foreach(($field->options ?? []) as $opt)
                                <label style="display:flex;align-items:center;gap:.5rem;font-size:.9375rem;color:#374151;cursor:pointer;">
                                    <input type="radio" name="{{ $field->name }}" value="{{ $opt }}" {{ old($field->name) === $opt ? 'checked' : '' }}
                                           style="width:1rem;height:1rem;">
                                    {{ $opt }}
                                </label>
                            @endforeach
                        </div>
                    @elseif($field->type === 'checkboxes')
                        <div style="display:flex;flex-direction:column;gap:.5rem;">
                            @foreach(($field->options ?? []) as $opt)
                                <label style="display:flex;align-items:center;gap:.5rem;font-size:.9375rem;color:#374151;cursor:pointer;">
                                    <input type="checkbox" name="{{ $field->name }}[]" value="{{ $opt }}"
                                           {{ is_array(old($field->name)) && in_array($opt, old($field->name)) ? 'checked' : '' }}
                                           style="width:1rem;height:1rem;">
                                    {{ $opt }}
                                </label>
                            @endforeach
                        </div>
                    @elseif($field->type === 'consent')
                        <label style="display:flex;align-items:flex-start;gap:.5rem;font-size:.9375rem;color:#374151;cursor:pointer;">
                            <input type="checkbox" name="{{ $field->name }}" value="1" {{ old($field->name) ? 'checked' : '' }}
                                   {{ $field->is_required ? 'required' : '' }}
                                   style="width:1rem;height:1rem;margin-top:.25rem;">
                            {{ $field->label }}
                            @if($field->is_required) <span style="color:#ef4444;">*</span> @endif
                        </label>
                    @endif

                    @error($field->name)
                        <p style="color:#ef4444;font-size:.8125rem;margin:.25rem 0 0;">{{ $message }}</p>
                    @enderror
                </div>
            @endforeach
        </div>

        <button type="submit"
                style="padding:.6875rem 2rem;background:#f97316;color:#fff;border:none;border-radius:8px;font-size:1rem;font-weight:700;cursor:pointer;">
            Submit
        </button>
    </form>
</div>
