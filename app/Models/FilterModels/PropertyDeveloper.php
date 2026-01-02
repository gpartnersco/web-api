<?php

namespace App\Models\FilterModels;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static where(string $string, int $int)
 * @method static create(array|string $postData)
 * @method static find(int $id)
 */
class PropertyDeveloper extends Model
{
    protected $connection = 'mysql';

    protected $table = 'property_developer';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = ['name'];
    public $timestamps = false;
}
