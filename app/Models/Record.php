<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Record extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'type',
        'amount',
        'note',
        'date',
    ];

    public function category(){
        return $this->belongsTo('App\Models\Category');
    }
}
