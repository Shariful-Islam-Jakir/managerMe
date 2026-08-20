<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TaskList extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'position',
    ];

    public function user():BelongsTo
    {
        return $this->belongsTo(user::class);
    }

    public function tasks():HasMany
    {
        return $this->hasMany(task::class);
    }

    public function scopeOrdered($query)
    {
        return $query->OrderBy('position');
    }

}
