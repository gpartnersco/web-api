<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static where(string $string, int $int)
 * @method static create(array|string $postData)
 * @method static find(int $id)
 */
class Property extends Model
{
    protected $connection = 'mysql';

    protected $table = 'property';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = ['name_en', 'name_ro', 'name_ru', 'link_en',
        'link_ro', 'link_ru', 'description_en', 'description_ro', 'description_ru', 'features_en', 'features_ro', 'features_ru',
        'ID_main_image', 'ID_pdf', 'ID_agent', 'ID_category', 'price', 'ID_price_type', 'area', 'number_of_rooms',
        'ID_building_purpose_type', 'ID_building_type', 'ID_housing_condition_type', 'ID_industrial_purpose_type',
        'ID_land_type', 'ID_renovation_type', 'ID_location', 'ID_property_developer', 'pin', 'is_archived'
    ];

    public $timestamps = false;
}
