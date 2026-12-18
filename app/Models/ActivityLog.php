<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * One line of the audit trail: who did what to which record, and when.
 * Lines are only ever INSERTED. There is no route, form or button that edits or deletes them.
 */
class ActivityLog extends Model
{
    public const UPDATED_AT = null; // only created_at exists

    public const ACTIONS = [
        'created', 'updated', 'deleted', 'approved', 'rejected',
        'fulfilled', 'cancelled', 'login', 'login_failed', 'logout', 'exported',
        'contacted', 'registered', 'issued', 'revoked',
    ];

    protected $fillable = [
        'user_id', 'user_name', 'action', 'subject_type', 'subject_id',
        'subject_label', 'changes', 'ip_address',
    ];

    protected $casts = [
        'changes' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Write one log line. Never throws: a logging problem must not stop the real work.
     * Seeders and artisan commands are not logged (so the demo data does not fill the log),
     * but automated tests are.
     */
    public static function record(string $action, ?Model $subject = null, ?string $label = null, ?array $changes = null, ?string $actor = null): void
    {
        if (app()->runningInConsole() && ! app()->runningUnitTests()) {
            return;
        }

        try {
            $user = auth()->user();

            static::create([
                'user_id' => $user?->id,
                'user_name' => $actor ?? $user?->name ?? 'Public visitor',
                'action' => $action,
                'subject_type' => $subject ? class_basename($subject) : null,
                'subject_id' => $subject?->getKey(),
                'subject_label' => $label !== null
                    ? mb_substr($label, 0, 191)
                    : ($subject && method_exists($subject, 'activityLabel') ? mb_substr($subject->activityLabel(), 0, 191) : null),
                'changes' => $changes ?: null,
                'ip_address' => request()?->ip(),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public function getActionBadgeAttribute(): string
    {
        return match ($this->action) {
            'created', 'approved', 'fulfilled', 'login', 'registered', 'issued' => 'success',
            'updated' => 'primary',
            'deleted', 'rejected', 'login_failed', 'revoked' => 'danger',
            'cancelled' => 'warning',
            default => 'secondary',
        };
    }

    public function getActionLabelAttribute(): string
    {
        return ucfirst(str_replace('_', ' ', $this->action));
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when(! empty($filters['action']), fn ($q) => $q->where('action', $filters['action']))
            ->when(! empty($filters['subject_type']), fn ($q) => $q->where('subject_type', $filters['subject_type']))
            ->when(! empty($filters['user']), function ($q) use ($filters) {
                $q->where('user_name', 'like', '%' . addcslashes(trim($filters['user']), '%_') . '%');
            })
            ->when(! empty($filters['from']), fn ($q) => $q->where('created_at', '>=', Carbon::parse($filters['from'])->startOfDay()))
            ->when(! empty($filters['to']), fn ($q) => $q->where('created_at', '<=', Carbon::parse($filters['to'])->endOfDay()));
    }
}
