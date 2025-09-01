<?php

namespace App\Models;

use CodeIgniter\Model;

class AttendancesModel extends Model
{
    protected $table = 'attendances';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'event_id',
        'status_id',
        'remarks',
        'recorded_by',
        'timein',
        'timeout',
    ];

    public function getAttendances()
    {
        return $this->findAll();
    }

    public function getAttendanceById($id)
    {
        return $this->where('id', $id)->first();
    }

    public function exists($userId, $eventId)
    {
        return $this->where('user_id', $userId)
                    ->where('event_id', $eventId)
                    ->countAllResults() > 0;
    }

    public function recordTimeout($userId, $eventId)
    {
        // Get the existing attendance record
        $attendance = $this->where('user_id', $userId)
                        ->where('event_id', $eventId)
                        ->first();

        if (!$attendance) {
            return false; // No record to update
        }

        // Update the timeout
        return $this->update($attendance['id'], [
            'timeout' => date('Y-m-d H:i:s')
        ]);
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
                a.timein,
                a.timeout,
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

    public function getAttendancesByOrganization($organizationId)
    {
        return $this->db->table('events e')
            ->select("
                e.id AS event_id,
                e.title AS event_title,
                SUM(CASE WHEN l.value = 'Present' THEN 1 ELSE 0 END) AS Present,
                SUM(CASE WHEN l.value IS NULL OR l.value = 'Absent' THEN 1 ELSE 0 END) AS Absent
            ")
            ->join('attendances a', 'e.id = a.event_id', 'left')
            ->join('legends l', 'a.status_id = l.id', 'left')
            ->join('users u', 'u.organization_id = e.organization_id', 'left') // ensure all users are included
            ->where('e.organization_id', $organizationId)
            ->groupBy('e.id, e.title')
            ->get()
            ->getResultArray();
    }

    
    public function getAttendancesByEvent($organizationId, $eventId)
    {
        // Get legends for this organization
        $legends = $this->db->table('legends')
            ->where('organization_id', $organizationId)
            ->get()
            ->getResultArray();

        $legendMap = [];
        foreach ($legends as $legend) {
            $legendMap[strtolower($legend['name'])] = $legend; // keep full row
        }

        // Fetch all users in this organization
        $users = $this->db->table('users')
            ->where('organization_id', $organizationId)
            ->get()
            ->getResultArray();

        // Fetch attendance for this event (with legend join)
        $attendances = $this->db->table('attendances a')
            ->select('a.user_id, l.name AS status_name, l.value AS status_value')
            ->join('legends l', 'a.status_id = l.id', 'left')
            ->where('a.event_id', $eventId)
            ->get()
            ->getResultArray();

        $attendanceMap = [];
        foreach ($attendances as $att) {
            $attendanceMap[$att['user_id']] = [
                'status_name'  => $att['status_name'],
                'status_value' => $att['status_value'],
            ];
        }

        // Build final results
        $results = [];
        foreach ($users as $user) {
            $status = $attendanceMap[$user['id']] ?? [
                'status_name'  => 'Absent',
                'status_value' => $legendMap['absent']['value'] ?? 'A'
            ];

            $results[] = [
                'user_id'      => $user['id'],
                'email'        => $user['email'],   // since `users` table has no `name`
                'status_name'  => $status['status_name'],
                'status_value' => $status['status_value'],
            ];
        }

        return $results;
    }


}