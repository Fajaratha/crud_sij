<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prajurit extends Model
{
    use HasFactory;

    protected $table = 'prajurit';

    protected $primaryKey = 'id';

    protected $fillable = [
        'nama',
        'nrp',
        'pangkat',
        'jabatan',
        'satuan'
    ];

    public $timestamps = true;
}