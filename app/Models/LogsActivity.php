<?php

namespace App\Models\Concerns;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

/**
 * Add "use LogsActivity;" to a model and every create, update and delete of it is written to the activity log.
 * Laravel calls bootLogsActivity() by itself when the model is first used (the boot + TraitName convention).
 *
 * A model may define:
 *   activityLabel(): string               a readable name, e.g. "DNR-0007 Aarav Patel"
 *   activityActionFor(array $changed): ?string   turn an update into a better word, e.g. "approved"
 */
trait LogsActivity
{
    public static function bootLogsActivity(): void
    {
        static::created(function (Model $model) {
            ActivityLog::record('created', $model);
        });

        static::updated(function (Model $model) {
            $changes = [];

            foreach ($model->getChanges() as $field => $new) {
                if (in_array($field, ['updated_at', 'remember_token'], true)) {
                    continue; // technical noise
                }

                // Never write a password (or its hash) to the log.
                $changes[$field] = $field === 'password'
                    ? ['old' => '***', 'new' => '*** (changed)']
                    : ['old' => self::activityValue($model->getOriginal($field)), 'new' => self::activityValue($new)];
            }

            if ($changes === []) {
                return; // saved without a real change
            }

            $action = method_exists($model, 'activityActionFor') ? $model->activityActionFor(array_keys($changes)) : null;

            ActivityLog::record($action ?? 'updated', $model, null, $changes);
        });

        static::deleted(function (Model $model) {
            ActivityLog::record('deleted', $model);
        });
    }

    // Short, printable form of any value.
    private static function activityValue(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d H:i');
        }

        return mb_substr(is_scalar($value) ? (string) $value : json_encode($value), 0, 120);
    }
}
