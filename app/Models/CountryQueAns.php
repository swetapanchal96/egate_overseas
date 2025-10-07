<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountryQueAns extends Model
{
    protected $table = 'country_que_ans';

    protected $fillable = [
        'country_id',
        'question',
        'answer',
        'iStatus',
        'isDelete',
        'created_at',
        'updated_at',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
}
