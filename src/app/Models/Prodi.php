<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    protected $fillable = ['fakultas_id', 'kode_prodi', 'nama_prodi', 'jenjang', 'akreditasi'];

    public function fakultas()
    {
        return $this->belongsTo(Fakultas::class, 'fakultas_id');
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
