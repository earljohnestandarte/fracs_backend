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

    public function getAttendanceWithEvents($studentId, $organizationId) // to be modified
    {
        return $this->db->table('events e')
            ->select('
                e.id AS event_id,
                e.title,
                e.start_date,
                e.end_date,
                e.location,
                a.id AS attendance_id,
                a.timestamp,
                a.remarks,
                l.name AS status_name,
                l.value AS status_value
            ')
            ->join('attendances a', 'e.id = a.event_id AND a.user_id = ' . $this->db->escape($studentId), 'left')
            ->join('legends l', 'a.status_id = l.id', 'left')
            ->where('e.organization_id', $organizationId)
            ->get()
            ->getResultArray();
    }

    public function getStatusLegends($organizationId)
    {
        return $this->db->table('legends')
            ->select('id, name, value')
            ->where('organization_id', $organizationId)
            ->get()
            ->getResultArray();
    }

}