<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrmawaMember extends Model
{
    protected $fillable = [
        'ormawa_id',
        'user_id',
        'name',
        'position',
        'is_bph',
        'avatar',
    ];

    protected $casts = [
        'is_bph' => 'boolean',
    ];

    /**
     * Get the Ormawa that the member belongs to.
     */
    public function ormawa(): BelongsTo
    {
        return $this->belongsTo(Ormawa::class);
    }

    /**
     * Get the User account associated with this member (if any).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
