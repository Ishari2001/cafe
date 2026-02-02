<?php 
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    
    // Allow phone instead of email
    protected $allowedFields = ['name', 'phone', 'password'];
    
    protected $useTimestamps = true;
}
