<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $fillable = [
        'perusahaan_id',
        'membership_type_id',
        'tanggal_mulai',
        'tanggal_selesai'
    ];

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class);
    }

    public function membershipType()
    {
        return $this->belongsTo(MembershipType::class);
    }
}
