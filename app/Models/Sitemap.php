<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static where(string $string, int $int)
 * @method static create(array|string $postData)
 * @method static find(int $id)
 */
class Sitemap extends Model
{
    protected $connection = 'mysql';

    protected $table = 'sitemap';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = ['ID_property', 'ID_category', 'url'];

    const CREATED_AT = 'last_modified';
    const UPDATED_AT = 'last_modified';
}
