<?php

namespace App\Models;

use App\Observers\PolicyObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(PolicyObserver::class)]
class Policy extends Model
{
    protected $fillable = [
        'name',
        'version',
        'content',
        'is_active',
        'user_id',
    ];
}
