<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Symfony\Component\VarDumper\Caster\Caster;

class Task extends Model
{
    /** @use HasFactory<\Database\Factories\TaskFactory> */
    use HasFactory, HasUuids;

    protected $fillable = [
        "id",
        'creator',
        'title',
        'description',
        'repeat',
        'period',
        'created_at'
    ];

    protected $hidden = [
        "updated_at"
    ];

    protected $casts = [
        'repeat' => 'boolean',
        'created_at' => 'datetime',
    ];

    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
