<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static create(array|string $postData)
 * @method static find(int $id)
 */
class PropertyCarousel extends Model
{
    protected $connection = 'mysql';

    protected $table = 'property_carousel';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = ['ID_property', 'ID_image', 'carousel_position'];
    public $timestamps = false;
}
