<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['name', 'description', 'user_id'];
    
    protected static function booted()
    {
        static::creating(function ($project){
            if (!$project->user_id && auth()->check()){
                 $project->user_id = auth()->id();
            }
        });
    }

    public function user():BelongsTo {
        return $this->belongsTo(User::class);
    }
    public function tasks(): HasMany{
        return $this->hasMany(Task::class);
    }

    public function scopeActive($query){
        return $query->whereHas('tasks', function ($query){
            $query->where('status', '!=', 'completed');
        });
    }

}
