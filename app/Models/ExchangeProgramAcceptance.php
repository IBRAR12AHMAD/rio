<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExchangeProgramAcceptance extends Model
{
    protected $fillable = [
        'created_by',
        'application_id',
        'has_nominated',
        'acceptance_letter_host',
        'nomination_letter',
        'updated_by_admin'
    ];

    public function UserName()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
