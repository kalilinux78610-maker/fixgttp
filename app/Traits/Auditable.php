<?php

namespace App\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

trait Auditable
{
    public static function bootAuditable()
    {
        static::created(function ($model) {
            $model->logActivity('created', null, $model->getAttributes());
        });

        static::updated(function ($model) {
            $oldValues = array_intersect_key($model->getOriginal(), $model->getDirty());
            $newValues = $model->getDirty();
            
            // Remove timestamps and remember_token from diff if not needed
            unset($oldValues['updated_at'], $newValues['updated_at']);
            unset($oldValues['remember_token'], $newValues['remember_token']);

            if (!empty($newValues)) {
                $model->logActivity('updated', $oldValues, $newValues);
            }
        });

        static::deleted(function ($model) {
            $model->logActivity('deleted', $model->getAttributes(), null);
        });
    }

    protected function logActivity($event, $old = null, $new = null)
    {
        $userId = Auth::id();
        $userName = Auth::user()?->name;

        // Fallback for password resets where the user is not authenticated yet
        if (!$userId && $this instanceof \App\Models\User) {
            $userId = $this->id;
            $userName = $this->name;
        }

        AuditLog::create([
            'user_id' => $userId,
            'user_name' => $userName ?? 'System',
            'event' => $event,
            'model_type' => get_class($this),
            'model_id' => $this->id,
            'old_values' => $old,
            'new_values' => $new,
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }
}
