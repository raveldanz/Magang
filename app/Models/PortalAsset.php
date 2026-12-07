<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalAsset extends Model
{
    protected $primaryKey = 'slot';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = ['slot', 'file_path', 'updated_by'];
}
