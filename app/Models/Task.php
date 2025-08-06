<?php

namespace App\Models;

use App\Events\TaskCompletedEvent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
     use HasFactory, SoftDeletes;

     protected $fillable = [
        'title', 'description','project_id',
        'assigned_to', 'status', 'priority', 'due_date'
     ];
     protected $casts =[
        'due_date'=> 'datetime'
     ];

     protected $dispatchesEvents =[
        'saved'=> TaskCompletedEvent::class,
     ];

     public function project(): BelongsTo{
        return $this->belongsTo(Project::class);
     }

     public function assignedUser(): BelongsTo{
        return $this->belongsTo(User::class, 'assigned_to');
     }
     public function setTitleAttribute($value)
     {
        $this->attributes['title']= ucfirst($value);
     }

     public function scopePending($query){
        return $query->where('status', 'pending');
     }
     public function scopeOverdue($query){
        return $query->where('due_date', '<', now())->where('status', '!=', 'completed');
     }
     public function scopeHighPriority($query){
        return $query->whereIn('priority', ['high', 'urgent']);
     }
}
