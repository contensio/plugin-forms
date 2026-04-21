<?php

/**
 * Form Builder - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Forms\Http\Controllers\Frontend;

use Contensio\Forms\Models\Form;
use Contensio\Forms\Models\FormSubmission;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class FormController extends Controller
{
    /** Display the form. */
    public function show(string $slug)
    {
        $form = Form::where('slug', $slug)->active()
            ->with(['fields' => fn ($q) => $q->orderBy('sort_order')])
            ->firstOrFail();

        return view('contensio-forms::public.form', compact('form'));
    }

    /** Process form submission. */
    public function submit(Request $request, string $slug)
    {
        $form = Form::where('slug', $slug)->active()
            ->with('fields')
            ->firstOrFail();

        // Honeypot check
        if ($form->antispam_honeypot && $request->filled('_hp_check')) {
            return redirect()->route('contensio-forms.public.success', $form->slug);
        }

        // Build validation rules per field
        $rules = [];
        foreach ($form->fields as $field) {
            if ($field->isLayoutField()) {
                continue;
            }

            $fieldRules = [];
            $fieldRules[] = $field->is_required ? 'required' : 'nullable';

            match ($field->type) {
                'email'  => $fieldRules[] = 'email',
                'url'    => $fieldRules[] = 'url',
                'number' => $fieldRules[] = 'numeric',
                'date'   => $fieldRules[] = 'date',
                default  => null,
            };

            if ($field->validation) {
                if (isset($field->validation['max_length'])) {
                    $fieldRules[] = 'max:' . $field->validation['max_length'];
                }
            }

            if ($field->type === 'checkboxes') {
                $fieldRules[] = 'array';
            }

            $rules[$field->name] = $fieldRules;
        }

        $validated = $request->validate($rules);

        // Collect data
        $data = [];
        foreach ($form->fields as $field) {
            if ($field->isLayoutField()) {
                continue;
            }
            $data[$field->name] = $validated[$field->name] ?? null;
        }

        FormSubmission::create([
            'form_id'      => $form->id,
            'data'         => $data,
            'ip_address'   => $request->ip(),
            'user_agent'   => $request->userAgent(),
            'status'       => 'new',
            'submitted_at' => now(),
        ]);

        $form->increment('submissions_count');

        // Redirect
        if ($form->redirect_url) {
            return redirect()->away($form->redirect_url);
        }

        return redirect()->route('contensio-forms.public.success', $form->slug);
    }

    /** Success page after submission. */
    public function success(string $slug)
    {
        $form = Form::where('slug', $slug)->firstOrFail();
        return view('contensio-forms::public.success', compact('form'));
    }
}
