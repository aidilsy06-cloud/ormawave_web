<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrmawaApplication extends Model
{
    protected $fillable = [
        'ormawa_id',
        'user_id',
        'document_path',
        'notes',
        'status',
    ];

    /**
     * Get the Ormawa that the application belongs to.
     */
    public function ormawa(): BelongsTo
    {
        return $this->belongsTo(Ormawa::class);
    }

    /**
     * Get the User (Student) who submitted the application.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
