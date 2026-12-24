<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Booking extends Model
{
    const LABELS = ['PENDING' => 'Menunggu tanggapan', 'ACCEPTED' => 'Diterima', 'COMPLETED' => 'Selesai', 'CANCELLED' => 'Dibatalkan', 'REJECTED' => 'Ditolak'];

    protected $guarded = ['id'];

    protected $casts = ['scheduled_at' => 'datetime', 'completed_at' => 'datetime'];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function worker()
    {
        return $this->belongsTo(User::class, 'worker_id');
    }

    public function review()
    {
        return $this->hasOne(Review::class)->withTrashed();
    }

    public function scopeForUser($q, User $u)
    {
        return $u->role === 'admin' ? $q : $q->where($u->role === 'customer' ? 'customer_id' : 'worker_id', $u->id);
    }

    public function recordEvent($actor)
    {
        DB::table('booking_events')->insert(['booking_id' => $this->id, 'user_id' => $actor, 'status' => $this->status, 'created_at' => $this->updated_at]);
    }
}
