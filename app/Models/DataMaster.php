<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DataMaster extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'data_master';

    protected $fillable = [
        'name',
        'description',
        'category',
    ];

    protected $dates = ['deleted_at']; // penting untuk SoftDeletes
}
    