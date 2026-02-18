<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class MembershipType extends Model
{
    protected $fillable = ['nama_membership','deskripsi','harga'];

    public function members()
    {
        return $this->hasMany(Member::class);
    }
}
