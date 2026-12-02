<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    use HasFactory;


    protected $fillable = [
        'title',
        'description',
        'starts_at',
        'venue',
        'capacity',
        'status',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'capacity' => 'integer',
    ];

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    // 辅助方法：计算剩余名额（方便后续判断和视图显示）
    public function remainingSeats(): int
    {
        return max(0, $this->capacity - $this->registrations()->count());
    }
}

