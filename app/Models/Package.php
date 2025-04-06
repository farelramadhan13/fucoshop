<?php

namespace App\Models;

use App\Observers\PackageObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy([PackageObserver::class])]
class Package extends Model
{
    protected $guarded = ['id', 'created_at'];
    
    public function games(): BelongsTo
    {
        return $this->belongsTo(Game::class, 'game_id');
    }
}
