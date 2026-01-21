<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalProcess extends Model
{
    protected $table = 'approval_process'; 
    protected $fillable = [
        'created_by',
        'application_id',
        'order_number',
        'sender_by',
        'receivd_by',
        'approval_status',
        'status',
        'reason',
        'rejection_remarks'
    ];

    public function receivedBy()
    {
        return $this->belongsTo(User::class, 'receivd_by');
    }
    
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

}
