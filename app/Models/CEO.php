<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static where(string $string, int $int)
 * @method static create(array|string $postData)
 * @method static find(int $id)
 */
class CEO extends Model
{
    protected $connection = 'mysql';

    protected $table = 'ceo';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = ['text_en', 'text_ro', 'text_ru', 'ID_category'];
    public $timestamps = false;
}
