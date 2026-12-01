<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'user_id',
    'item_id',
    'kelas',
    'jurusan',
    'jumlah',
    'tanggal_pinjam',
    'tanggal_kembali',
    'tanggal_dikembalikan',
    'status',
    'keperluan',
])]
class Borrowing extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}