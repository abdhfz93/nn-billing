<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function ($model) {
            AuditLog::create([
                'user_id'     => Auth::id(),
                'action'      => 'created',
                'entity_type' => class_basename($model),
                'entity_id'   => (string) $model->getKey(),
                'old_values'  => null,
                'new_values'  => $model->getAttributes(),
            ]);
        });

        static::updated(function ($model) {
            $dirty = $model->getDirty();
            if (empty($dirty)) {
                return;
            }
            AuditLog::create([
                'user_id'     => Auth::id(),
                'action'      => 'updated',
                'entity_type' => class_basename($model),
                'entity_id'   => (string) $model->getKey(),
                'old_values'  => array_intersect_key($model->getOriginal(), $dirty),
                'new_values'  => $dirty,
            ]);
        });

        static::deleted(function ($model) {
            AuditLog::create([
                'user_id'     => Auth::id(),
                'action'      => 'deleted',
                'entity_type' => class_basename($model),
                'entity_id'   => (string) $model->getKey(),
                'old_values'  => $model->getOriginal(),
                'new_values'  => null,
            ]);
        });
    }
}
