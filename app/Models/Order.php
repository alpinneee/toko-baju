<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'bank_tujuan',
        'nama_pengirim',
        'bukti_transfer',
        'total_amount',
        'status',
        'nama_pemesan',
        'alamat',
        'no_telepon',
        'email'
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
