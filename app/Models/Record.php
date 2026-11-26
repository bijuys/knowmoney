<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Record extends Model {
    protected $guarded = [];
    public $timestamps = false;
    protected $casts = ['data' => 'array', 'deleted' => 'boolean'];
}
