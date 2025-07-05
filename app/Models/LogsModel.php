<?php

namespace App\Models;
use CodeIgniter\Model;
class LogsModel extends Model
{
    protected $table = 'logs';
    
    public function getLogs()
    {
        return $this->findAll();
    }
    public function getLogById($id)
    {
        return $this->where('id', $id)->first();
    }
}