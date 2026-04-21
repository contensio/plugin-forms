{{-- Settings hub card for Form Builder plugin --}}
@php
    try {
        $formsTotal  = \Contensio\Forms\Models\Form::count();
        $formsActive = \Contensio\Forms\Models\Form::active()->count();
        $totalSubs   = \Contensio\Forms\Models\FormSubmission::count();
    } catch (\Throwable) {
        $formsTotal  = 0;
        $formsActive = 0;
        $totalSubs   = 0;
    }
@endphp
<div class="bg-white border border-gray-200 rounded-xl p-5">
    <div class="flex items-center justify-between mb-3">
        <h3 class="text-sm font-semibold text-gray-900 flex items-center gap-2">
            <i class="bi bi-ui-checks-grid text-gray-400"></i>
            Forms
        </h3>
    </div>
    <div class="grid grid-cols-3 gap-2 mb-3 text-sm">
        <div>
            <div class="text-xl font-bold text-green-600">{{ $formsActive }}</div>
            <div class="text-xs text-gray-500">Active</div>
        </div>
        <div>
            <div class="text-xl font-bold text-gray-900">{{ $formsTotal }}</div>
            <div class="text-xs text-gray-500">Forms</div>
        </div>
        <div>
            <div class="text-xl font-bold text-blue-600">{{ $totalSubs }}</div>
            <div class="text-xs text-gray-500">Responses</div>
        </div>
    </div>
    <a href="{{ route('contensio-forms.admin.index') }}"
       class="block w-full px-3 py-1.5 text-xs text-center border border-gray-200 text-gray-600 rounded-lg hover:bg-gray-50 transition-colors">
        Manage Forms
    </a>
</div>
