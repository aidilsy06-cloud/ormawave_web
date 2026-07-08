<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    protected $fillable = [
        'ormawa_id',
        'title',
        'slug',
        'description',
        'location',
        'start_date',
        'end_date',
        'image',
        'status',
        'lpj_file',
        'lpj_status',
        'lpj_note',
        'actual_budget',
        'lpj_uploaded_at',
        'presence_code',
        'presence_expires_at',
        'presence_active',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'lpj_uploaded_at' => 'datetime',
        'presence_expires_at' => 'datetime',
        'presence_active' => 'boolean',
    ];

    /**
     * Get the Ormawa that owns the event.
     */
    public function ormawa(): BelongsTo
    {
        return $this->belongsTo(Ormawa::class);
    }

    /**
     * Get the registrations for this event.
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    /**
     * Scope query to active/upcoming events.
     */
    public function scopeUpcoming($query)
    {
        return $query->where('start_date', '>=', now())->orderBy('start_date', 'asc');
    }
}
