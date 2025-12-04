<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Players extends Model
{
    protected $fillable = ['player_id', 'ign', 'level', 'current_rank', 'highest_rank', 'dojo_id'];

    /** @use HasFactory<\Database\Factories\PlayersFactory> */
    use HasFactory;

    public function dojo() {
        return $this->belongsTo(Dojo::class);
    }
}
