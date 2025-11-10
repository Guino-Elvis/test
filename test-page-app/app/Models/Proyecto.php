<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
     use HasFactory;

    protected $table = 'proyectos';

    protected $fillable = [
        'file_name',
        'file_path',
        'file_type',
        'link',
        'resource_type',
    ];

        // Relación: Un proyecto tiene un scan principal
    public function scan()
    {
        return $this->hasOne(Scan::class);
    }

}
