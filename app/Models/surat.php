<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class surat extends Model
{
    //
    use HasFactory;
    protected $fillable = [
        'nomor_surat',
        'perihal',
        'tujuan',
        'isi_surat',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
