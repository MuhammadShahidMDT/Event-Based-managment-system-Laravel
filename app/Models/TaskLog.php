<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id',
        'event_type',
        'description',
    ];

    /**
     * Get the task associated with this log
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }
}

