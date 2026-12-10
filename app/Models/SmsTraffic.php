<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmsTraffic extends Model
{
    protected $connection = 'a2p_source';
    protected $table = 'log_final_sms_transaction';
    protected $keyType = 'string';
    public $incrementing = false;
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }
}