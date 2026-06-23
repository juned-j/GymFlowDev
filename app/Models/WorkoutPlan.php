<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkoutPlan extends Model
{

    use BelongsToTenant;
    protected $fillable = [
        'tenant_id',
        'name',
        'goal_type',
        'difficulty',
        'created_by_user_id',
    ];
    protected $casts = [
        'is_default' => 'boolean',
    ];
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
    public function workouts(): HasMany
    {
        return $this->hasMany(Workout::class);
    }
    public function memberPlans(): HasMany
    {
        return $this->hasMany(MemberWorkoutPlan::class);
    }
}
