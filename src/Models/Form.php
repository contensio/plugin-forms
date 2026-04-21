<?php

/**
 * Form Builder - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Forms\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Form extends Model
{
    use SoftDeletes;

    protected $table = 'contensio_forms';

    protected $fillable = [
        'title', 'slug', 'description', 'status',
        'success_message', 'redirect_url',
        'send_notification_email', 'notification_emails',
        'antispam_honeypot', 'submissions_count',
    ];

    protected function casts(): array
    {
        return [
            'notification_emails'     => 'array',
            'send_notification_email' => 'boolean',
            'antispam_honeypot'       => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $form) {
            if (empty($form->slug)) {
                $base  = Str::slug($form->title) ?: 'form';
                $slug  = $base;
                $count = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base . '-' . $count++;
                }
                $form->slug = $slug;
            }
        });
    }

    /* ── Relations ─────────────────────────────────────────────────────── */

    public function fields(): HasMany
    {
        return $this->hasMany(FormField::class, 'form_id')->orderBy('sort_order');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(FormSubmission::class, 'form_id');
    }

    /* ── Scopes ────────────────────────────────────────────────────────── */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /* ── Helpers ───────────────────────────────────────────────────────── */

    public function isOpen(): bool
    {
        return $this->status === 'active';
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'active' => 'bg-green-50 text-green-700 border border-green-200',
            'draft'  => 'bg-yellow-50 text-yellow-700 border border-yellow-200',
            'closed' => 'bg-gray-100 text-gray-500 border border-gray-200',
            default  => 'bg-gray-100 text-gray-500 border border-gray-200',
        };
    }
}
