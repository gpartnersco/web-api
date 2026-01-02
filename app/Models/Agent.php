<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static where(string $string, int $int)
 * @method static create(array|string $postData)
 * @method static find(int $id)
 */
class Agent extends Model
{
    protected $connection = 'mysql';

    protected $table = 'agent';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = ['name_ro', 'name_ru', 'phone', 'ID_image'];
    public $timestamps = false;
}
