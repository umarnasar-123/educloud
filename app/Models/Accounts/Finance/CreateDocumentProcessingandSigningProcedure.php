<?php

namespace App\Models\Accounts\Finance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreateDocumentProcessingandSigningProcedure extends Model
{
    use HasFactory;
    public $timestamps = true;
    protected $table = 'acc_signing_criteria';

    protected $fillable = [
        'assign_company',
        'authorization_code',
        'signing_criteria_code',
        'signing_criteria',
        'status',
        'created_by',
        'updated_by'
    ];
}
