<?php

namespace App\Models;
use CodeIgniter\Model;
class LogsModel extends Model
{
    protected $table = 'logs';
    
    public function findLogs()
    {
        return $this->findAll();
    }
    public function findLogById($id)
    {
        return $this->where('id', $id)->first();
    }
}