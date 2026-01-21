<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class university extends Model
{
    protected $table = 'universities';
    protected $fillable = [
        'university_name',
        'country',
        'state',
        'city',
        'status',
    ];
    public function countryDetail()
    {
        return $this->belongsTo(Country::class, 'country', 'id');
    }
    public function stateDetail()
    {
        return $this->belongsTo(State::class, 'state', 'id');
    }
    public function cityDetail()
    {
        return $this->belongsTo(City::class, 'city', 'id');
    }
}
