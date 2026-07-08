<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ormawa extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category',
        'description',
        'logo',
        'vision',
        'mission',
        'instagram',
        'facebook',
        'website',
        'recruitment_open',
        'recruitment_description',
    ];

    protected $casts = [
        'recruitment_open' => 'boolean',
    ];

    /**
     * Get the recruitment applications for this Ormawa.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(OrmawaApplication::class);
    }

    /**
     * Get the members of the Ormawa.
     */
    public function members(): HasMany
    {
        return $this->hasMany(OrmawaMember::class);
    }

    /**
     * Get the BPH (board of directors) members.
     */
    public function bphMembers(): HasMany
    {
        return $this->hasMany(OrmawaMember::class)->where('is_bph', true);
    }

    /**
     * Get the regular members.
     */
    public function regularMembers(): HasMany
    {
        return $this->hasMany(OrmawaMember::class)->where('is_bph', false);
    }

    /**
     * Get the events for the Ormawa.
     */
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    /**
     * Get the documentations/gallery for the Ormawa.
     */
    public function documentations(): HasMany
    {
        return $this->hasMany(Documentation::class);
    }

    /**
     * Get the users who are admins of this Ormawa.
     */
    public function admins(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'ormawa_admin');
    }

    /**
     * Get the elections for the Ormawa.
     */
    public function elections(): HasMany
    {
        return $this->hasMany(Election::class);
    }

    /**
     * Get the transactions/cash flow for the Ormawa.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
