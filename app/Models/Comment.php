<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    protected $fillable = ['name', 'body'];

    public function photo(): BelongsTo
    {
        return $this->belongsTo(Photo::class);
    }
}
