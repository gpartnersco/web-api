<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static where(string $string, int $int)
 * @method static create(array|string $postData)
 * @method static find(int $id)
 */
class Metadata extends Model
{
    protected $connection = 'mysql';

    protected $table = 'metadata';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = ['ID_property', 'ID_category', 'meta_title_en', 'meta_title_ro', 'meta_title_ru', 'meta_description_en', 'meta_description_ro', 'meta_description_ru'];
    public $timestamps = false;
}
