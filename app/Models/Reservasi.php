<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'pemesanan'; 
    protected $primaryKey = 'id_pemesanan'; 
    public $timestamps = false; 

    protected $fillable = [
        'id_kamar', 
        'id_customer', 
        'nama_customer', 
        'no_telepon', 
        'tanggal_check_in', 
        'tanggal_check_out'
    ];
}