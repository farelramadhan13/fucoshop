<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $guarded = ['id', 'created_at'];
    
    public function games(): BelongsTo
    {
        return $this->belongsTo(Game::class, 'game_id');
    }
}
