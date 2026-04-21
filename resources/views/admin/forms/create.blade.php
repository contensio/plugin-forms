@extends('contensio::admin.layout')
@section('title', 'New Form')

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('contensio-forms.admin.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors"><i class="bi bi-arrow-left text-lg"></i></a>
    <h1 class="text-xl font-semibold text-gray-900">New Form</h1>
</div>

@if($errors->any())
    <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-lg text-sm">
        <ul class="list-disc list-inside">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<form action="{{ route('contensio-forms.admin.store') }}" method="POST" class="max-w-xl">
    @csrf
    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Form Title <span class="text-red-500">*</span></label>
            <input type="text" name="title" required maxlength="200" value="{{ old('title') }}" placeholder="e.g. Contact Form, Feedback Survey"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="3" maxlength="2000" placeholder="Optional description shown above the form..."
                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">{{ old('description') }}</textarea>
        </div>
    </div>
    <div class="mt-4">
        <button type="submit" class="px-5 py-2.5 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">Create Form</button>
    </div>
</form>
@endsection
