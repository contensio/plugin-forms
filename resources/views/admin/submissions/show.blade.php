@extends('contensio::admin.layout')
@section('title', 'Submission #' . $submission->id)

@section('content')
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('contensio-forms.admin.submissions', $form->id) }}" class="text-gray-400 hover:text-gray-600 transition-colors"><i class="bi bi-arrow-left text-lg"></i></a>
        <h1 class="text-xl font-semibold text-gray-900">Submission #{{ $submission->id }}</h1>
    </div>
    <div class="flex items-center gap-2">
        <form action="{{ route('contensio-forms.admin.submissions.update', [$form->id, $submission->id]) }}" method="POST" class="flex items-center gap-1">
            @csrf @method('PATCH')
            <select name="status" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                @foreach(['new', 'read', 'starred', 'archived'] as $s)
                    <option value="{{ $s }}" {{ $submission->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </form>
        <form action="{{ route('contensio-forms.admin.submissions.destroy', [$form->id, $submission->id]) }}" method="POST" onsubmit="return confirm('Delete this submission?')">
            @csrf @method('DELETE')
            <button class="inline-flex items-center px-2.5 py-1.5 text-xs text-red-600 border border-red-200 rounded-lg hover:bg-red-50 transition-colors"><i class="bi bi-trash"></i></button>
        </form>
    </div>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
            <table class="w-full text-sm">
                <tbody class="divide-y divide-gray-100">
                    @foreach($form->fields as $field)
                        @if($field->isLayoutField()) @continue @endif
                        @php $value = $submission->data[$field->name] ?? null; @endphp
                        <tr>
                            <td class="px-5 py-3 text-gray-500 font-medium bg-gray-50 w-1/3 align-top">{{ $field->label }}</td>
                            <td class="px-5 py-3 text-gray-900">
                                @if(is_array($value))
                                    {{ implode(', ', $value) }}
                                @elseif($value)
                                    <span class="whitespace-pre-line">{{ $value }}</span>
                                @else
                                    <span class="text-gray-300 italic">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="bg-white border border-gray-200 rounded-xl p-5 space-y-3 h-fit">
        <h3 class="text-sm font-semibold text-gray-700 mb-1">Details</h3>
        <div class="text-xs text-gray-500 space-y-2">
            <div class="flex justify-between"><span class="text-gray-400">Form</span><span class="text-gray-700 font-medium">{{ $form->title }}</span></div>
            <div class="flex justify-between"><span class="text-gray-400">Status</span><span class="text-gray-700 font-medium">{{ ucfirst($submission->status) }}</span></div>
            <div class="flex justify-between"><span class="text-gray-400">Submitted</span><span class="text-gray-700">{{ $submission->submitted_at?->format('M j, Y g:i A') ?? '-' }}</span></div>
            <div class="flex justify-between"><span class="text-gray-400">IP</span><span class="text-gray-700 font-mono">{{ $submission->ip_address ?? '-' }}</span></div>
        </div>
    </div>
</div>
@endsection
