<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HecNocConfirmation extends Model
{
    protected $fillable = [
        'created_by',
        'application_id',
        'update_by_admin',
        'hec_noc_received',
        'conditional_offer_riphah',
        'hec_noc_file'
    ];

    public function StudentName()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
