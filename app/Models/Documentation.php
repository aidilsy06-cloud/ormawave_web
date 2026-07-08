<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Documentation extends Model
{
    protected $table = 'documentations';

    protected $fillable = [
        'ormawa_id',
        'event_id',
        'title',
        'description',
        'image_path',
    ];

    /**
     * Get the Ormawa that owns the documentation.
     */
    public function ormawa(): BelongsTo
    {
        return $this->belongsTo(Ormawa::class);
    }

    /**
     * Get the event associated with the documentation.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
