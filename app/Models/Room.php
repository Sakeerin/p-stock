<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Room extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_id', 'room_id',
        'customer_name', 'customer_phone', 'customer_email',
        'start_date', 'end_date', 'status', 'notes'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function scopeActiveRange($query)
    {
        $today = Carbon::today();
        return $query->where('start_date', '<=', $today)
                     ->where('end_date', '>=', $today)
                     ->whereIn('status', ['pending','confirmed']);
    }
}
