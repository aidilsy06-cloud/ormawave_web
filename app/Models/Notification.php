<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'ormawa_id',
        'title',
        'message',
        'is_read',
        'type',
        'category',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    /**
     * Get the User that owns the notification.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the Ormawa that owns the notification.
     */
    public function ormawa(): BelongsTo
    {
        return $this->belongsTo(Ormawa::class);
    }
}
