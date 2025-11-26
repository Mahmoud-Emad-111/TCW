<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;

    // Disable auto-increment
    public $incrementing = false;

    // Specify primary key type
    protected $keyType = 'string';
}
