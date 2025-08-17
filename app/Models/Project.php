<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    const STATUS_AVAILABLE   = 'available';
    const STATUS_UNAVAILABLE = 'unavailable';
    const STATUS_OTHER       = 'other';

    protected $fillable = [
        'project_id', 'number', 'floor', 'area', 'price', 'status', 'notes'
    ];

    protected $casts = [
        'area' => 'decimal:2',
        'price' => 'decimal:2',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // ตัวช่วยแปลงสถานะเป็นภาษาไทย
    public function getStatusThaiAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_AVAILABLE   => 'ห้องว่าง',
            self::STATUS_UNAVAILABLE => 'ห้องไม่ว่าง',
            default                  => 'อื่น ๆ',
        };
    }

    // ตรวจหาการทับซ้อนของการจองช่วงวันที่
    public function hasBookingOverlap(string $start, string $end): bool
    {
        return $this->bookings()
            ->whereIn('status', ['pending','confirmed'])
            ->where(function ($q) use ($start, $end) {
                $q->whereBetween('start_date', [$start, $end])
                  ->orWhereBetween('end_date', [$start, $end])
                  ->orWhere(function ($qq) use ($start, $end) {
                      $qq->where('start_date', '<=', $start)
                         ->where('end_date', '>=', $end);
                  });
            })->exists();
    }
}
