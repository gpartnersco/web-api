<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static where(string $string, int $int)
 * @method static create(array|string $postData)
 * @method static find(int $id)
 */
class LeadOrigin extends Model
{
    protected $connection = 'mysql';

    protected $table = 'lead_origin';
    protected $primaryKey = 'ID';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = ['ID_lead', 'url', 'ID_property', 'ID_category', 'source_name', 'comment', 'ID_agent', 'language'];
    const CREATED_AT = 'origin_date';
    const UPDATED_AT = 'origin_date';
}
