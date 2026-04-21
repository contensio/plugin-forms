@extends('contensio::admin.layout')
@section('title', 'Builder - ' . $form->title)

@section('content')
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('contensio-forms.admin.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors"><i class="bi bi-arrow-left text-lg"></i></a>
        <div>
            <h1 class="text-xl font-semibold text-gray-900">{{ $form->title }}</h1>
            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $form->statusBadgeClass() }}">{{ ucfirst($form->status) }}</span>
        </div>
    </div>
    <div class="flex items-center gap-2">
        <a href="{{ route('contensio-forms.admin.submissions', $form->id) }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
            <i class="bi bi-inbox"></i> Submissions <span class="ml-1 text-xs text-gray-400">{{ $form->submissions_count }}</span>
        </a>
        <a href="{{ route('contensio-forms.admin.settings', $form->id) }}"
           class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
            <i class="bi bi-gear"></i> Settings
        </a>
        @if($form->isOpen())
            <a href="{{ route('contensio-forms.public.show', $form->slug) }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                <i class="bi bi-box-arrow-up-right"></i> Preview
            </a>
        @endif
    </div>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Field canvas --}}
    <div class="lg:col-span-2">
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            <div class="px-5 py-3 bg-gray-50 border-b border-gray-200 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-gray-700">Fields</h3>
                <span class="text-xs text-gray-400">{{ $form->fields->count() }} {{ $form->fields->count() === 1 ? 'field' : 'fields' }}</span>
            </div>

            @if($form->fields->isEmpty())
                <div class="px-6 py-12 text-center text-gray-400">
                    <i class="bi bi-ui-checks-grid text-3xl block mb-2"></i>
                    <p class="text-sm">No fields yet. Add fields from the panel on the right.</p>
                </div>
            @else
                <div class="divide-y divide-gray-100" id="field-list">
                    @foreach($form->fields as $field)
                    <div class="px-5 py-4 hover:bg-gray-50 group" data-field-id="{{ $field->id }}">
                        <div class="flex items-start gap-3">
                            <div class="text-gray-300 mt-1 cursor-grab">
                                <i class="bi bi-grip-vertical"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-0.5">
                                    @php $icons = \Contensio\Forms\Models\FormField::typeIcons(); @endphp
                                    <i class="{{ $icons[$field->type] ?? 'bi-dash' }} text-gray-400 text-sm"></i>
                                    <span class="font-medium text-gray-900 text-sm">{{ $field->label }}</span>
                                    @if($field->is_required)
                                        <span class="text-red-400 text-xs">required</span>
                                    @endif
                                    <span class="text-xs text-gray-400 bg-gray-100 px-1.5 py-0.5 rounded">{{ \Contensio\Forms\Models\FormField::typeLabel($field->type) }}</span>
                                    @if($field->width === 'half')
                                        <span class="text-xs text-gray-400">half</span>
                                    @endif
                                </div>
                                @if($field->description)
                                    <div class="text-xs text-gray-400">{{ $field->description }}</div>
                                @endif
                                @if($field->isChoiceField() && $field->options)
                                    <div class="text-xs text-gray-400 mt-0.5">Options: {{ implode(', ', $field->options) }}</div>
                                @endif
                                <div class="text-xs font-mono text-gray-300 mt-0.5">{{ $field->name }}</div>
                            </div>
                            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button onclick="document.getElementById('edit-{{ $field->id }}').classList.toggle('hidden')"
                                        class="inline-flex items-center px-2 py-1 text-xs text-gray-500 border border-gray-200 rounded hover:bg-gray-100">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('contensio-forms.admin.builder.fields.destroy', [$form->id, $field->id]) }}" method="POST"
                                      onsubmit="return confirm('Remove this field?')">
                                    @csrf @method('DELETE')
                                    <button class="inline-flex items-center px-2 py-1 text-xs text-red-500 border border-red-200 rounded hover:bg-red-50"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </div>

                        {{-- Inline edit (hidden by default) --}}
                        <div id="edit-{{ $field->id }}" class="hidden mt-3 pt-3 border-t border-gray-100">
                            <form action="{{ route('contensio-forms.admin.builder.fields.update', [$form->id, $field->id]) }}" method="POST" class="space-y-3">
                                @csrf @method('PUT')
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Label</label>
                                        <input type="text" name="label" value="{{ $field->label }}" maxlength="500"
                                               class="w-full border border-gray-300 rounded px-2.5 py-1.5 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                                    </div>
                                    <div>
                                        <label class="block text-xs text-gray-500 mb-1">Placeholder</label>
                                        <input type="text" name="placeholder" value="{{ $field->placeholder }}" maxlength="500"
                                               class="w-full border border-gray-300 rounded px-2.5 py-1.5 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Description</label>
                                    <input type="text" name="description" value="{{ $field->description }}" maxlength="1000"
                                           class="w-full border border-gray-300 rounded px-2.5 py-1.5 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                                </div>
                                @if($field->isChoiceField())
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Options (JSON array)</label>
                                    <input type="text" name="options" value="{{ json_encode($field->options) }}"
                                           placeholder='["Option 1","Option 2","Option 3"]'
                                           class="w-full border border-gray-300 rounded px-2.5 py-1.5 text-sm font-mono focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                                </div>
                                @endif
                                <div class="flex items-center gap-4">
                                    <label class="flex items-center gap-1.5 text-sm text-gray-600 cursor-pointer">
                                        <input type="checkbox" name="is_required" value="1" {{ $field->is_required ? 'checked' : '' }}
                                               class="w-3.5 h-3.5 rounded border-gray-300 text-ember-500 focus:ring-ember-400"> Required
                                    </label>
                                    <select name="width" class="border border-gray-300 rounded px-2 py-1 text-xs focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                                        <option value="full" {{ $field->width === 'full' ? 'selected' : '' }}>Full width</option>
                                        <option value="half" {{ $field->width === 'half' ? 'selected' : '' }}>Half width</option>
                                    </select>
                                    <button type="submit" class="px-3 py-1 bg-ember-500 hover:bg-ember-600 text-white text-xs font-medium rounded transition-colors">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Add field panel --}}
    <div>
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Add Field</h3>
            <form action="{{ route('contensio-forms.admin.builder.fields.store', $form->id) }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Type</label>
                    <select name="type" required class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                        @php $icons = \Contensio\Forms\Models\FormField::typeIcons(); @endphp
                        <optgroup label="Input">
                            @foreach(['text','textarea','email','number','url','phone'] as $t)
                                <option value="{{ $t }}">{{ \Contensio\Forms\Models\FormField::typeLabel($t) }}</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Choice">
                            @foreach(['select','radio','checkboxes'] as $t)
                                <option value="{{ $t }}">{{ \Contensio\Forms\Models\FormField::typeLabel($t) }}</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Date & Time">
                            @foreach(['date','time'] as $t)
                                <option value="{{ $t }}">{{ \Contensio\Forms\Models\FormField::typeLabel($t) }}</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Special">
                            @foreach(['hidden','consent'] as $t)
                                <option value="{{ $t }}">{{ \Contensio\Forms\Models\FormField::typeLabel($t) }}</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Layout">
                            @foreach(['heading','paragraph','divider'] as $t)
                                <option value="{{ $t }}">{{ \Contensio\Forms\Models\FormField::typeLabel($t) }}</option>
                            @endforeach
                        </optgroup>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Label</label>
                    <input type="text" name="label" required maxlength="500" placeholder="Field label"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                </div>
                <label class="flex items-center gap-1.5 text-sm text-gray-600 cursor-pointer">
                    <input type="checkbox" name="is_required" value="1"
                           class="w-3.5 h-3.5 rounded border-gray-300 text-ember-500 focus:ring-ember-400"> Required
                </label>
                <button type="submit" class="w-full px-4 py-2 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">
                    <i class="bi bi-plus-lg mr-1"></i> Add Field
                </button>
            </form>
        </div>

        {{-- Embed info --}}
        @if($form->isOpen())
        <div class="bg-white border border-gray-200 rounded-xl p-5 mt-4">
            <h3 class="text-sm font-semibold text-gray-700 mb-2">Embed</h3>
            <p class="text-xs text-gray-400 mb-2">Add a "Form" block to any page and select this form, or link directly:</p>
            <code class="block text-xs font-mono text-gray-500 bg-gray-50 px-3 py-2 rounded select-all break-all">{{ url('/forms/' . $form->slug) }}</code>
        </div>
        @endif
    </div>
</div>
@endsection
