<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static where(string $string, int $int)
 * @method static create(array|string $postData)
 * @method static find(int $id)
 */
class Lead extends Model
{
    protected $connection = 'mysql';

    protected $table = 'lead';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = ['name', 'phone', 'is_archived'];
    public $timestamps = false;
}
