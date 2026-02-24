<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnershipRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicant_name',
        'company',
        'contact',
        'partnership_type',
        'status',
        'notes',
        'proposal_file',
    ];
}
