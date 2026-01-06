<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'event',
        'name',
        'email',
        'message',
        'classification',
        'summary',
        'suggested_response',
        'status'
    ];
}
