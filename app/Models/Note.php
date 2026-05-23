<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;// Agregar para usar factories
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // agregar para usar soft deletes

class Note extends Model
{
    use HasFactory, SoftDeletes; // <-- AGREGAR AQUÍ

    protected $fillable = ['title', 'content', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}