<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class makeTodo extends Model
{
    use HasFactory;
    protected $table='todo';
    protected $fillable = ['task','is_done'];

}
