<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['feature_id', 'user_id', 'rating', 'comment', 'reviewer_name'];

    protected $casts = ['rating' => 'integer'];

    public function feature()
    {
        return $this->belongsTo(Feature::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
