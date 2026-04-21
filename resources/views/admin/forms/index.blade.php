@extends('contensio::admin.layout')
@section('title', 'Forms')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl font-semibold text-gray-900">Forms</h1>
    <a href="{{ route('contensio-forms.admin.create') }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">
        <i class="bi bi-plus-lg"></i> New Form
    </a>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
@endif

{{-- Status tabs --}}
<div class="flex gap-1 mb-4 border-b border-gray-200">
    @foreach(['all' => 'All', 'active' => 'Active', 'draft' => 'Draft'] as $key => $label)
    <a href="{{ route('contensio-forms.admin.index', ['status' => $key]) }}"
       class="px-4 py-2 text-sm font-medium border-b-2 -mb-px transition-colors {{ $status === $key ? 'border-ember-500 text-ember-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
        {{ $label }}
        @if(isset($counts[$key]))
            <span class="ml-1 text-xs {{ $status === $key ? 'text-ember-400' : 'text-gray-400' }}">{{ $counts[$key] }}</span>
        @endif
    </a>
    @endforeach
</div>

<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
    @if($forms->isEmpty())
        <div class="px-6 py-16 text-center text-gray-400">
            <i class="bi bi-ui-checks-grid text-4xl block mb-3"></i>
            No forms found.
            <div class="mt-3">
                <a href="{{ route('contensio-forms.admin.create') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">
                    <i class="bi bi-plus-lg"></i> Create your first form
                </a>
            </div>
        </div>
    @else
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Form</th>
                    <th class="px-4 py-3 text-center font-medium text-gray-600">Submissions</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Created</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($forms as $form)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <a href="{{ route('contensio-forms.admin.builder', $form->id) }}" class="font-medium text-gray-900 hover:text-ember-600">{{ $form->title }}</a>
                        @if($form->description)
                            <div class="text-xs text-gray-400 mt-0.5">{{ Str::limit($form->description, 60) }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <a href="{{ route('contensio-forms.admin.submissions', $form->id) }}" class="font-semibold {{ $form->submissions_count > 0 ? 'text-blue-600 hover:text-blue-700' : 'text-gray-400' }}">
                            {{ $form->submissions_count }}
                        </a>
                    </td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $form->statusBadgeClass() }}">{{ ucfirst($form->status) }}</span>
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-400">{{ $form->created_at->format('M j, Y') }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            <a href="{{ route('contensio-forms.admin.builder', $form->id) }}"
                               class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">Builder</a>
                            <a href="{{ route('contensio-forms.admin.settings', $form->id) }}"
                               class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors"><i class="bi bi-gear"></i></a>
                            <form action="{{ route('contensio-forms.admin.destroy', $form->id) }}" method="POST" onsubmit="return confirm('Delete this form and all its submissions?')">
                                @csrf @method('DELETE')
                                <button class="inline-flex items-center px-2 py-1.5 text-xs text-red-600 border border-red-200 rounded-lg hover:bg-red-50 transition-colors"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($forms->hasPages())
            <div class="px-4 py-3 border-t border-gray-100">{{ $forms->links() }}</div>
        @endif
    @endif
</div>
@endsection
