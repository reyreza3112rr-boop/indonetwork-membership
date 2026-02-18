<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{
    protected $fillable = ['nama_perusahaan','email','no_telp','alamat'];

    public function members()
    {
        return $this->hasMany(Member::class);
    }
}
