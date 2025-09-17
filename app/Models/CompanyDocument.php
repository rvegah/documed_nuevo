<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CompanyDocument extends Pivot
{
    protected $table = 'company_document';
    public $incrementing = false; // La clave no es autoincremental
}
