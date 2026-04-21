@extends('contensio::admin.layout')
@section('title', 'Submissions - ' . $form->title)

@section('content')
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('contensio-forms.admin.builder', $form->id) }}" class="text-gray-400 hover:text-gray-600 transition-colors"><i class="bi bi-arrow-left text-lg"></i></a>
        <h1 class="text-xl font-semibold text-gray-900">{{ $form->title }} - Submissions</h1>
    </div>
    @if($submissions->total() > 0)
    <a href="{{ route('contensio-forms.admin.submissions.export', $form->id) }}"
       class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
        <i class="bi bi-download"></i> Export CSV
    </a>
    @endif
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
@endif

<div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
    @if($submissions->isEmpty())
        <div class="px-6 py-16 text-center text-gray-400">
            <i class="bi bi-inbox text-4xl block mb-3"></i>
            No submissions yet.
        </div>
    @else
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="px-4 py-3 text-left font-medium text-gray-600">#</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Summary</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-600">Submitted</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($submissions as $sub)
                @php
                    $preview = collect($sub->data)->filter()->take(2)->map(fn($v) => is_array($v) ? implode(', ', $v) : Str::limit($v, 40))->implode(' / ');
                @endphp
                <tr class="hover:bg-gray-50 {{ $sub->status === 'new' ? 'bg-blue-50/30' : '' }}">
                    <td class="px-4 py-3 text-gray-400 font-mono text-xs">{{ $sub->id }}</td>
                    <td class="px-4 py-3">
                        <a href="{{ route('contensio-forms.admin.submissions.show', [$form->id, $sub->id]) }}"
                           class="text-gray-900 hover:text-ember-600 {{ $sub->status === 'new' ? 'font-semibold' : '' }}">
                            {{ $preview ?: '(empty)' }}
                        </a>
                    </td>
                    <td class="px-4 py-3">
                        @if($sub->status === 'new')
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700 border border-blue-200">New</span>
                        @elseif($sub->status === 'starred')
                            <span class="text-yellow-500"><i class="bi bi-star-fill"></i></span>
                        @else
                            <span class="text-xs text-gray-400">{{ ucfirst($sub->status) }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-xs text-gray-400">{{ $sub->submitted_at?->diffForHumans() ?? $sub->created_at->diffForHumans() }}</td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('contensio-forms.admin.submissions.show', [$form->id, $sub->id]) }}"
                           class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">View</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($submissions->hasPages())
            <div class="px-4 py-3 border-t border-gray-100">{{ $submissions->links() }}</div>
        @endif
    @endif
</div>
@endsection
