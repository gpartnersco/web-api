<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static where(string $string, int $int)
 * @method static create(array|string $postData)
 * @method static find(int $id)
 */
class Category extends Model
{
    protected $connection = 'mysql';

    protected $table = 'category';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = ['name_en', 'name_ro', 'name_ru', 'link_en', 'link_ro', 'link_ru',
        'ID_image', 'ID_pdf', 'building_purpose_type', 'building_type', 'housing_condition_type',
        'industrial_purpose_type', 'land_type', 'location', 'renovation_type', 'area',
        'number_of_rooms', 'property_developer'
    ];

    public $timestamps = false;
}
