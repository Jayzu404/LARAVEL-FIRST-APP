<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dojo extends Model
{
    protected $fillable = ['location'];
    
    /** @use HasFactory<\Database\Factories\DojoFactory> */
    use HasFactory;

    public function players() {
        return $this->hasMany(Players::class);
    }
}
