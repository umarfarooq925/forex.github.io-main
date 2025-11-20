<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BrokerReview extends Model
{
    use HasFactory, SoftDeletes ;

    protected $fillable = [
        'broker_id',
        'title',
        'thumbnail',
        'slug',
        'meta_tags',
        'meta_description',
        'body',
    ];



    /**
     * Get the broker that owns the BrokerReview
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function broker()
    {
        return $this->belongsTo(Broker::class, 'broker_id', 'id');
    }
}
