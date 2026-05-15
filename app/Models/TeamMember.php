<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = ['name', 'role', 'photo', 'bio', 'phone', 'email', 'sort_order', 'is_active', 'status', 'ordination_date', 'retirement_date'];

    protected $casts = [
        'is_active' => 'boolean',
        'ordination_date' => 'date',
        'retirement_date' => 'date',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
