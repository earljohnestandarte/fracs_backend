<?php

namespace App\Models;

use CodeIgniter\Model;

class AttendancesModel extends Model
{
    protected $table = 'attendances';

    public function getAttendances()
    {
        return $this->findAll();
    }

    public function getAttendanceById($id)
    {
        return $this->where('id', $id)->first();
    }
}