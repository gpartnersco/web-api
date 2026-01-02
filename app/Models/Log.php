<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static where(string $string, int $int)
 * @method static create(array|string $postData)
 * @method static find(int $id)
 */
class Log extends Model
{
    protected $connection = 'mysql';

    protected $table = 'logs';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = ['ID_admin', 'log_description'];

    const CREATED_AT = 'log_date';
    const UPDATED_AT = 'log_date';
}
