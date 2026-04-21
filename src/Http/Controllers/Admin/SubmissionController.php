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
use Contensio\Forms\Models\FormSubmission;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubmissionController extends Controller
{
    public function index(int $formId)
    {
        $form = Form::with('fields')->findOrFail($formId);

        $query = $form->submissions()->latest('submitted_at');

        if ($status = request('status')) {
            $query->where('status', $status);
        }

        $submissions = $query->paginate(30)->withQueryString();

        return view('contensio-forms::admin.submissions.index',
            compact('form', 'submissions'));
    }

    public function show(int $formId, int $submissionId)
    {
        $form       = Form::with('fields')->findOrFail($formId);
        $submission = $form->submissions()->findOrFail($submissionId);

        if ($submission->status === 'new') {
            $submission->markAsRead();
        }

        return view('contensio-forms::admin.submissions.show',
            compact('form', 'submission'));
    }

    public function updateStatus(Request $request, int $formId, int $submissionId)
    {
        $form       = Form::findOrFail($formId);
        $submission = $form->submissions()->findOrFail($submissionId);

        $request->validate(['status' => 'required|in:new,read,starred,archived']);
        $submission->update(['status' => $request->input('status')]);

        return back()->with('success', 'Status updated.');
    }

    public function destroy(int $formId, int $submissionId)
    {
        $form       = Form::findOrFail($formId);
        $submission = $form->submissions()->findOrFail($submissionId);
        $submission->delete();
        $form->decrement('submissions_count');

        return redirect()->route('contensio-forms.admin.submissions', $formId)
            ->with('success', 'Submission deleted.');
    }

    /** Export all submissions as CSV. */
    public function export(int $formId)
    {
        $form        = Form::with('fields')->findOrFail($formId);
        $submissions = $form->submissions()->latest('submitted_at')->get();

        $filename = 'submissions-' . $form->slug . '-' . now()->format('Y-m-d') . '.csv';

        return new StreamedResponse(function () use ($form, $submissions) {
            $handle = fopen('php://output', 'w');

            // Header
            $headers = ['#', 'Submitted At', 'Status', 'IP'];
            foreach ($form->fields as $field) {
                if (! $field->isLayoutField()) {
                    $headers[] = $field->label;
                }
            }
            fputcsv($handle, $headers);

            // Rows
            foreach ($submissions as $i => $sub) {
                $row = [$i + 1, $sub->submitted_at?->format('Y-m-d H:i:s'), $sub->status, $sub->ip_address];
                foreach ($form->fields as $field) {
                    if (! $field->isLayoutField()) {
                        $value = $sub->data[$field->name] ?? '';
                        if (is_array($value)) {
                            $value = implode(', ', $value);
                        }
                        $row[] = $value;
                    }
                }
                fputcsv($handle, $row);
            }

            fclose($handle);
        }, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
