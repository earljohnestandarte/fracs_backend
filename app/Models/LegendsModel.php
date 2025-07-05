<?php

namespace App\Models;
use CodeIgniter\Model;

class LegendsModel extends Model
{
    protected $table = 'legends';

    public function getLegends()
    {
        return $this->findAll();
    }

    public function getLegendById($id)
    {
        return $this->where('id', $id)->first();
    }
}