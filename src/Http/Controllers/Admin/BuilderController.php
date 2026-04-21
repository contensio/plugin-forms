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
use Contensio\Forms\Models\FormField;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class BuilderController extends Controller
{
    /** Show the form builder canvas. */
    public function show(int $id)
    {
        $form = Form::with(['fields' => fn ($q) => $q->orderBy('sort_order')])->findOrFail($id);
        return view('contensio-forms::admin.forms.builder', compact('form'));
    }

    /** Add a new field. */
    public function storeField(Request $request, int $formId)
    {
        $form = Form::findOrFail($formId);

        $request->validate([
            'type'  => 'required|in:' . implode(',', FormField::types()),
            'label' => 'required|string|max:500',
        ]);

        $maxOrder = $form->fields()->max('sort_order') ?? 0;

        $form->fields()->create([
            'type'        => $request->input('type'),
            'label'       => strip_tags(trim($request->input('label'))),
            'is_required' => $request->boolean('is_required'),
            'sort_order'  => $maxOrder + 1,
        ]);

        return redirect()->route('contensio-forms.admin.builder', $formId);
    }

    /** Update a field. */
    public function updateField(Request $request, int $formId, int $fieldId)
    {
        $field = FormField::where('form_id', $formId)->findOrFail($fieldId);

        $request->validate([
            'label'       => 'sometimes|string|max:500',
            'description' => 'nullable|string|max:1000',
            'placeholder' => 'nullable|string|max:500',
            'is_required' => 'sometimes',
            'width'       => 'sometimes|in:full,half',
            'options'     => 'nullable|json',
            'validation'  => 'nullable|json',
        ]);

        $data = $request->only(['label', 'description', 'placeholder', 'width']);
        $data['is_required'] = $request->boolean('is_required');

        if ($request->filled('label')) {
            $data['label'] = strip_tags(trim($request->input('label')));
        }

        if ($request->has('options')) {
            $data['options'] = $request->input('options') ? json_decode($request->input('options'), true) : null;
        }
        if ($request->has('validation')) {
            $data['validation'] = $request->input('validation') ? json_decode($request->input('validation'), true) : null;
        }

        $field->update($data);

        return redirect()->route('contensio-forms.admin.builder', $formId);
    }

    /** Delete a field. */
    public function destroyField(int $formId, int $fieldId)
    {
        FormField::where('form_id', $formId)->findOrFail($fieldId)->delete();
        return redirect()->route('contensio-forms.admin.builder', $formId);
    }

    /** Reorder fields via AJAX. */
    public function reorderFields(Request $request, int $formId)
    {
        $order = $request->validate(['order' => 'required|array'])['order'];

        foreach ($order as $index => $fieldId) {
            FormField::where('id', $fieldId)->where('form_id', $formId)
                ->update(['sort_order' => $index]);
        }

        return response()->json(['ok' => true]);
    }
}
