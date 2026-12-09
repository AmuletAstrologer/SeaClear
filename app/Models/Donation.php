<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


#[Fillable(['user_id', 'amount', 'currency', 'amount_eur', 'monthly'])]
class Donation extends Model
{
    function user(): belongsTo
    {
        return $this->belongsTo(User::class);
    }
}
