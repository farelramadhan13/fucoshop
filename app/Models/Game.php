<?php

namespace App\Models;

use App\Observers\GameObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([GameObserver::class])]
class Game extends Model
{
    protected $guarded = ['id', 'created_at'];
}
