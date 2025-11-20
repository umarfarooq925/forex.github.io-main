<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BrokerCategory extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'broker_category_name',
        'broker_category_image',
        'slug',
        'meta_keywords[]',
        'meta_description',
        'status',
    ];


    /**
     * Get all of the broker for the BrokerCategory
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function brokers()
    {
        return $this->hasMany(Broker::class, 'broker_category_id', 'id');
    }

}
