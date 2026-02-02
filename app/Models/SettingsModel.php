<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingsModel extends Model
{
    protected $table = 'system_settings';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'site_name', 
        'logo', 
        'processing_fee_low', 
        'processing_fee_high'
    ];
    protected $useTimestamps = true;
}
