<?php

namespace App\Models\FilterModels;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static where(string $string, int $int)
 * @method static create(array|string $postData)
 * @method static find(int $id)
 */
class Location extends Model
{
    protected $connection = 'mysql';

    protected $table = 'location';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = ['name_en', 'name_ro', 'name_ru'];
    public $timestamps = false;
}
