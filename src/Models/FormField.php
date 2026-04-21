<?php

/**
 * Form Builder - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Forms\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class FormField extends Model
{
    protected $table = 'contensio_form_fields';

    protected $fillable = [
        'form_id', 'type', 'label', 'description', 'placeholder',
        'name', 'is_required', 'width', 'options', 'validation', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'options'     => 'array',
            'validation'  => 'array',
            'is_required' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $field) {
            if (empty($field->name)) {
                $field->name = Str::slug($field->label, '_') . '_' . Str::random(4);
            }
        });
    }

    public function form(): BelongsTo
    {
        return $this->belongsTo(Form::class, 'form_id');
    }

    public function isChoiceField(): bool
    {
        return in_array($this->type, ['select', 'radio', 'checkboxes']);
    }

    public function isLayoutField(): bool
    {
        return in_array($this->type, ['heading', 'paragraph', 'divider']);
    }

    /** All supported field types. */
    public static function types(): array
    {
        return [
            'text', 'textarea', 'email', 'number', 'url', 'phone',
            'select', 'radio', 'checkboxes',
            'date', 'time',
            'hidden', 'consent',
            'heading', 'paragraph', 'divider',
        ];
    }

    /** Bootstrap icon for each field type. */
    public static function typeIcons(): array
    {
        return [
            'text'       => 'bi-type',
            'textarea'   => 'bi-text-paragraph',
            'email'      => 'bi-envelope',
            'number'     => 'bi-123',
            'url'        => 'bi-link-45deg',
            'phone'      => 'bi-telephone',
            'select'     => 'bi-chevron-bar-down',
            'radio'      => 'bi-ui-radios',
            'checkboxes' => 'bi-ui-checks',
            'date'       => 'bi-calendar',
            'time'       => 'bi-clock',
            'hidden'     => 'bi-eye-slash',
            'consent'    => 'bi-check2-square',
            'heading'    => 'bi-type-h1',
            'paragraph'  => 'bi-text-left',
            'divider'    => 'bi-hr',
        ];
    }

    public static function typeLabel(string $type): string
    {
        return match ($type) {
            'text'       => 'Short Text',
            'textarea'   => 'Long Text',
            'email'      => 'Email',
            'number'     => 'Number',
            'url'        => 'URL',
            'phone'      => 'Phone',
            'select'     => 'Dropdown',
            'radio'      => 'Multiple Choice',
            'checkboxes' => 'Checkboxes',
            'date'       => 'Date',
            'time'       => 'Time',
            'hidden'     => 'Hidden Field',
            'consent'    => 'Consent Checkbox',
            'heading'    => 'Heading',
            'paragraph'  => 'Paragraph',
            'divider'    => 'Divider',
            default      => ucfirst($type),
        };
    }
}
