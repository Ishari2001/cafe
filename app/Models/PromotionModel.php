<?php
namespace App\Models;

use CodeIgniter\Model;



class PromotionModel extends Model
{
    protected $table      = 'promotions';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'title',
        'promo_code',
        'discount_percent',
        'description',
        'image',
        'start_date',
        'end_date',
        'is_active'
    ];

    protected $useTimestamps = true;
}
