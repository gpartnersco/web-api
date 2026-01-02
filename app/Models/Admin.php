<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

/**
 * @method static where(string $string, int $int)
 * @method static create(array|string $postData)
 * @method static find(int $id)
 */
class Admin extends Model
{
    use HasApiTokens;

    protected $connection = 'mysql';

    protected $table = 'admin';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = ['username', 'password', 'ID_access_level'];

    public $timestamps = false;
}
