<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
#[Fillable(['title', 'description', 'status', 'assigned_to', 'created_by'])]
class Task extends Model
{
     public function assignedTo() {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function createdBy() {
        return $this->belongsTo(User::class, 'created_by');
    }
}
