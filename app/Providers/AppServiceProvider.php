<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
       Gate::before(function ($user, $ability) {
           return $user->hasRole('Super Admin') ? true : null;
       });

       Gate::policy(\Spatie\Permission\Models\Role::class, \App\Policies\RolePolicy::class);

       // Automatically log changes for ALL App\Models
       \Illuminate\Support\Facades\Event::listen('eloquent.*', function ($event, $data) {
           if (str_starts_with($event, 'eloquent.created:') || str_starts_with($event, 'eloquent.updated:') || str_starts_with($event, 'eloquent.deleted:')) {
               $model = $data[0] ?? null;
               
               if ($model instanceof \Illuminate\Database\Eloquent\Model && 
                   str_starts_with(get_class($model), 'App\\Models\\') && 
                   !$model instanceof \App\Models\AuditLog) {
                   
                   $action = explode(':', str_replace('eloquent.', '', $event))[0];
                   
                   $old = $action === 'updated' ? array_intersect_key($model->getOriginal(), $model->getDirty()) : ($action === 'deleted' ? $model->getAttributes() : null);
                   $new = $action === 'updated' ? $model->getDirty() : ($action === 'created' ? $model->getAttributes() : null);
                   
                   if ($action === 'updated') {
                       unset($old['updated_at'], $new['updated_at']);
                       if (empty($new)) return;
                   }

                   \App\Models\AuditLog::create([
                       'user_id' => \Illuminate\Support\Facades\Auth::id(),
                       'user_name' => \Illuminate\Support\Facades\Auth::user()?->name ?? (app()->runningInConsole() ? 'Superadmin' : 'Superadmin'),
                       'event' => $action,
                       'model_type' => get_class($model),
                       'model_id' => $model->getKey() ?: 0,
                       'old_values' => $old,
                       'new_values' => $new,
                       'ip_address' => \Illuminate\Support\Facades\Request::ip() ?? '127.0.0.1',
                       'user_agent' => \Illuminate\Support\Facades\Request::userAgent() ?? 'Console',
                   ]);
               }
           }
       });
    }
}
