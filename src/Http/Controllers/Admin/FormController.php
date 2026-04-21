<?php

/**
 * Form Builder - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Forms\Http\Controllers\Admin;

use Contensio\Forms\Models\Form;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class FormController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');
        $search = $request->query('search');

        $forms = Form::query()
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->when($search, fn ($q) => $q->where('title', 'like', '%' . $search . '%'))
            ->withCount('submissions')
            ->latest()
            ->paginate(30)
            ->withQueryString();

        $counts = [
            'all'    => Form::count(),
            'active' => Form::active()->count(),
            'draft'  => Form::where('status', 'draft')->count(),
        ];

        return view('contensio-forms::admin.forms.index',
            compact('forms', 'status', 'search', 'counts'));
    }

    public function create()
    {
        return view('contensio-forms::admin.forms.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:200',
            'description' => 'nullable|string|max:2000',
        ]);

        $form = Form::create([
            'title'           => strip_tags(trim($request->input('title'))),
            'description'     => trim($request->input('description', '')),
            'status'          => 'draft',
            'success_message' => 'Thank you! Your submission has been received.',
        ]);

        return redirect()->route('contensio-forms.admin.builder', $form->id)
            ->with('success', 'Form created. Now add some fields.');
    }

    public function settings(int $id)
    {
        $form = Form::findOrFail($id);
        return view('contensio-forms::admin.forms.settings', compact('form'));
    }

    public function updateSettings(Request $request, int $id)
    {
        $form = Form::findOrFail($id);

        $request->validate([
            'title'           => 'required|string|max:200',
            'description'     => 'nullable|string|max:2000',
            'status'          => 'required|in:draft,active,closed',
            'success_message' => 'nullable|string|max:2000',
            'redirect_url'    => 'nullable|url|max:2000',
        ]);

        $emails = [];
        if ($request->filled('notification_emails_raw')) {
            $emails = array_values(array_filter(
                array_map('trim', explode(',', $request->input('notification_emails_raw')))
            ));
        }

        $form->update([
            'title'                   => strip_tags(trim($request->input('title'))),
            'description'             => trim($request->input('description', '')),
            'status'                  => $request->input('status'),
            'success_message'         => trim($request->input('success_message', '')),
            'redirect_url'            => trim($request->input('redirect_url', '')),
            'send_notification_email' => $request->boolean('send_notification_email'),
            'notification_emails'     => $emails ?: null,
            'antispam_honeypot'       => $request->boolean('antispam_honeypot'),
        ]);

        return back()->with('success', 'Form settings saved.');
    }

    public function destroy(int $id)
    {
        Form::findOrFail($id)->delete();
        return redirect()->route('contensio-forms.admin.index')
            ->with('success', 'Form deleted.');
    }
}
