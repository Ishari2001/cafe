<?php
namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'total_amount',
        'promo_code',          // ✅ added
        'discount_percent',    // ✅ added
        'discount_amount',     // ✅ added
        'final_amount',        // ✅ added
        'status',
        'phone',
        'address',
        'delivery_datetime',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $returnType    = 'array';
}
