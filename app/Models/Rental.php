<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rental extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'item_id','penyewa_id','pemilik_id','tanggal_mulai','tanggal_selesai',
        'durasi_hari','total_harga','deposit','status','catatan','bukti_dp',
        'rating','ulasan',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function penyewa()
    {
        return $this->belongsTo(User::class, 'penyewa_id');
    }

    public function pemilik()
    {
        return $this->belongsTo(User::class, 'pemilik_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        $badges = [
            'pending'   => 'bg-warning text-dark',
            'dp_paid'   => 'bg-info text-dark',
            'active'    => 'bg-success',
            'finished'  => 'bg-secondary',
            'cancelled' => 'bg-danger',
        ];
        return $badges[$this->status] ?? 'bg-secondary';
    }

    public function getStatusLabelAttribute(): string
    {
        $labels = [
            'pending'   => 'Pending',
            'dp_paid'   => 'DP Paid',
            'active'    => 'Active',
            'finished'  => 'Finished',
            'cancelled' => 'Cancelled',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    public function getStepperProgressAttribute(): int
    {
        $steps = ['pending' => 0, 'dp_paid' => 33, 'active' => 67, 'finished' => 100, 'cancelled' => 0];
        return $steps[$this->status] ?? 0;
    }
}
