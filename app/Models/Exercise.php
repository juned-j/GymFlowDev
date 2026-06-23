<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Exercise extends Model
{

use BelongsToTenant;
    protected $fillable = [
        'tenant_id',
        'name',
        'muscle_group',
        'equipment',
        'video_url',
        'description',
    ];

    protected $casts = [
        // Automatically converts JSON strings from DB to array for Filament forms
        'description' => 'array', 
    ];

    public function workoutExercises()
    {
        return $this->hasMany(WorkoutExercise::class);
    }
    /**
     * Added: Relationship to map history trails safely
     */
    public function exerciseLogs(): HasMany
    {
        return $this->hasMany(ExerciseLog::class);
    }
}
