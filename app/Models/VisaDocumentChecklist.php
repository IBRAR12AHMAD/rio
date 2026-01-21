<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisaDocumentChecklist extends Model
{
    protected $fillable = [
        'created_by',
        'application_id',
        'update_by_admin',
        'checklist_files',
        'checklistitems',
        'all_files_submitted'
    ];

    public function sutdentName()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
