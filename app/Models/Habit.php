<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Habit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'frequency',
        'target_days',
        'color',
        'is_active',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function logs(){
        return $this->hasMany(HabitLog::class);
    }

}
