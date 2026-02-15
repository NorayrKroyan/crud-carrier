<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carrier extends Model
{
    protected $table = 'carrier';
    protected $primaryKey = 'id_carrier';
    public $incrementing = true;
    protected $keyType = 'int';

    public $timestamps = false; // because you use date_created/date_modified ints

    protected $fillable = [
        'carrier_name',
        'usdot_number',
        'id_drive',
        'mailing_address',
        'billing_emails',
        'latitude',
        'longitude',
        'is_deleted',
        'date_created',
        'date_modified',
        'id_state',
        'id_city',
    ];
}
