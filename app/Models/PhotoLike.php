<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['photo_id', 'visitor_id', 'ip_address'])]
class PhotoLike extends Model
{
    public function photo(): BelongsTo
    {
        return $this->belongsTo(Photo::class);
    }
}
