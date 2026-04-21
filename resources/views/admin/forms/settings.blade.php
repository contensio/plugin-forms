@extends('contensio::admin.layout')
@section('title', 'Settings - ' . $form->title)

@section('content')
<div class="flex items-center gap-3 mb-6">
    <a href="{{ route('contensio-forms.admin.builder', $form->id) }}" class="text-gray-400 hover:text-gray-600 transition-colors"><i class="bi bi-arrow-left text-lg"></i></a>
    <h1 class="text-xl font-semibold text-gray-900">{{ $form->title }} - Settings</h1>
</div>

@if(session('success'))
    <div class="mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">{{ session('success') }}</div>
@endif

<form action="{{ route('contensio-forms.admin.settings.update', $form->id) }}" method="POST" class="max-w-2xl space-y-6">
    @csrf

    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
        <h2 class="text-base font-semibold text-gray-900">General</h2>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Title</label>
            <input type="text" name="title" required maxlength="200" value="{{ old('title', $form->title) }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
            <textarea name="description" rows="2" maxlength="2000"
                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">{{ old('description', $form->description) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
            <select name="status" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
                @foreach(['draft', 'active', 'closed'] as $s)
                    <option value="{{ $s }}" {{ $form->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
        <h2 class="text-base font-semibold text-gray-900">After Submission</h2>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Success Message</label>
            <textarea name="success_message" rows="2" maxlength="2000"
                      class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">{{ old('success_message', $form->success_message) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Redirect URL</label>
            <input type="url" name="redirect_url" maxlength="2000" value="{{ old('redirect_url', $form->redirect_url) }}" placeholder="Leave blank to show success message"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
        <h2 class="text-base font-semibold text-gray-900">Notifications</h2>
        <label class="flex items-start gap-3 cursor-pointer">
            <input type="hidden" name="send_notification_email" value="0">
            <input type="checkbox" name="send_notification_email" value="1" {{ $form->send_notification_email ? 'checked' : '' }}
                   class="mt-0.5 w-4 h-4 rounded border-gray-300 text-ember-500 focus:ring-ember-400">
            <div>
                <div class="text-sm font-medium text-gray-700">Email notification on submission</div>
                <div class="text-xs text-gray-400 mt-0.5">Send an email when a new submission is received.</div>
            </div>
        </label>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Notification emails</label>
            <input type="text" name="notification_emails_raw"
                   value="{{ old('notification_emails_raw', $form->notification_emails ? implode(', ', $form->notification_emails) : '') }}"
                   placeholder="admin@example.com, support@example.com"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-ember-400 focus:border-transparent">
            <p class="mt-1 text-xs text-gray-400">Comma-separated email addresses.</p>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl p-6 space-y-4">
        <h2 class="text-base font-semibold text-gray-900">Anti-spam</h2>
        <label class="flex items-start gap-3 cursor-pointer">
            <input type="hidden" name="antispam_honeypot" value="0">
            <input type="checkbox" name="antispam_honeypot" value="1" {{ $form->antispam_honeypot ? 'checked' : '' }}
                   class="mt-0.5 w-4 h-4 rounded border-gray-300 text-ember-500 focus:ring-ember-400">
            <div>
                <div class="text-sm font-medium text-gray-700">Honeypot field</div>
                <div class="text-xs text-gray-400 mt-0.5">Adds a hidden field that catches bots. No CAPTCHA required.</div>
            </div>
        </label>
    </div>

    <button type="submit" class="px-5 py-2.5 bg-ember-500 hover:bg-ember-600 text-white text-sm font-medium rounded-lg transition-colors">Save Settings</button>
</form>
@endsection
