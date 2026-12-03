<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicTrainingMaterialSupply extends Model
{
    protected $table = 'b0339_supply';

    protected $fillable = ['sku_code', 'contact_name', 'warehouse_name', 'supply_note', 'tax_number', 'currency_code'];

    protected $casts = [];
}
