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

    public function markTimeout($userId, $eventId)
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


    public function findWithEventsByStudent($studentId, $organizationId)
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
                COALESCE(l.name, "Absent") AS status_name,
                COALESCE(l.value, "A") AS status_value
            ')
            ->join('attendances a', 'e.id = a.event_id AND a.user_id = ' . $this->db->escape($studentId), 'left')
            ->join('legends l', 'a.status_id = l.id', 'left')
            ->where('e.organization_id', $organizationId)
            ->get()
            ->getResultArray();
    }


    public function findStatusLegendsByOrganization($organizationId)
    {
        return $this->db->table('legends')
            ->select('id, name, value')
            ->where('organization_id', $organizationId)
            ->get()
            ->getResultArray();
    }

    public function findByOrganization($organizationId)
    {
        return $this->db->table('events e')
            ->select("
                e.id AS event_id,
                e.title AS event_title,
                e.start_date,
                e.end_date,
                e.start_time,
                e.end_time,
                e.location,
                SUM(CASE WHEN l.value = 'P' THEN 1 ELSE 0 END) AS Present,
                SUM(CASE WHEN l.value = 'L' THEN 1 ELSE 0 END) AS Late,
                SUM(CASE WHEN l.value = 'E' THEN 1 ELSE 0 END) AS Excused,
                (COUNT(u.id) - COUNT(a.id)) AS Absent
            ")
            ->join('users u', 'u.organization_id = e.organization_id') // ensures all users counted
            ->join('attendances a', 'a.event_id = e.id AND a.user_id = u.id', 'left')
            ->join('legends l', 'a.status_id = l.id', 'left')
            ->where('e.organization_id', $organizationId)
            ->whereIn('u.role_id', [1, 2])
            ->groupBy('e.id, e.title')
            ->get()
            ->getResultArray();
    }
  
    public function findByEvent($organizationId, $eventId)
    {
        // Get legends for this organization
        $legends = $this->db->table('legends')
            ->where('organization_id', $organizationId)
            ->get()
            ->getResultArray();

        $legendMap = [];
        foreach ($legends as $legend) {
            $legendMap[strtolower($legend['name'])] = $legend; // e.g. "absent" => full row
        }

        // Fetch all users in this organization (students only)
        $users = $this->db->table('users')
            ->where('organization_id', $organizationId)
            ->whereIn('role_id', [1, 2]) //only students
            ->get()
            ->getResultArray();

        // Fetch attendance for this event
        $attendances = $this->db->table('attendances a')
            ->select('a.user_id, l.name AS status_name, l.value AS status_value')
            ->join('legends l', 'a.status_id = l.id', 'left')
            ->join('users u', 'u.id = a.user_id') //needed for role filter
            ->where('a.event_id', $eventId)
            ->whereIn('u.role_id', [1, 2])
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
                'status_value' => $legendMap['absent']['value'] ?? 'A', //fallback
            ];

            $results[] = [
                'user_id'      => $user['id'],
                'email'        => $user['email'], 
                'status_name'  => $status['status_name'],
                'status_value' => $status['status_value'],
            ];
        }

        return $results;
    }

    public function findAttendanceSummaryByStudent($studentId, $organizationId)
    {
        return $this->db->query("
            SELECT 
                SUM(CASE WHEN l.value = 'P' THEN 1 ELSE 0 END) AS Present,
                SUM(CASE WHEN l.value = 'L' THEN 1 ELSE 0 END) AS Late,
                SUM(CASE WHEN l.value = 'E' THEN 1 ELSE 0 END) AS Excused,
                SUM(CASE WHEN a.id IS NULL THEN 1 ELSE 0 END) AS Absent,
                COUNT(DISTINCT e.id) AS TotalEvents,
                ROUND(
                    (SUM(CASE WHEN l.value IN ('P','L','E') THEN 1 ELSE 0 END) * 100.0) 
                    / NULLIF(COUNT(DISTINCT e.id), 0),
                    2
                ) AS AttendanceRate
            FROM events e
            LEFT JOIN attendances a 
                ON a.event_id = e.id AND a.user_id = ?
            LEFT JOIN legends l 
                ON a.status_id = l.id
            WHERE e.organization_id = ?
        ", [$studentId, $organizationId])->getRowArray();
    }



    public function findRecentAttendancesByStudent($studentId, $organizationId, $limit = 5)
    {
        return $this->db->table('events e')
            ->select('
                e.id AS event_id,
                e.title AS event_title,
                e.start_date,
                e.end_date,
                e.start_time,
                e.end_time,
                a.timein,
                a.timeout,
                COALESCE(l.name, "Absent") AS status_name,
                COALESCE(l.value, "A") AS status_value
            ')
            ->join('attendances a', 'a.event_id = e.id AND a.user_id = ' . $this->db->escape($studentId), 'left')
            ->join('legends l', 'a.status_id = l.id', 'left')
            ->where('e.organization_id', $organizationId)
            ->orderBy('e.start_date', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function findAttendanceSummaryByOrganization($organizationId)
    {
        return $this->db->query("
            SELECT 
                COALESCE(SUM(CASE WHEN l.value = 'P' THEN 1 ELSE 0 END), 0) AS Present,
                COALESCE(SUM(CASE WHEN l.value = 'L' THEN 1 ELSE 0 END), 0) AS Late,
                COALESCE(SUM(CASE WHEN l.value = 'E' THEN 1 ELSE 0 END), 0) AS Excused,
                COALESCE(SUM(CASE WHEN a.id IS NULL THEN 1 ELSE 0 END), 0) AS Absent,
                COUNT(DISTINCT e.id) AS TotalEvents,
                ROUND(
                    (
                        COALESCE(SUM(CASE WHEN l.value IN ('P','L','E') THEN 1 ELSE 0 END), 0) * 100.0
                    ) / NULLIF((
                        (SELECT COUNT(*) FROM users u WHERE u.organization_id = e.organization_id)
                        *
                        COUNT(DISTINCT e.id)
                    ), 0),
                    2
                ) AS AttendanceRate
            FROM events e
            LEFT JOIN attendances a ON a.event_id = e.id
            LEFT JOIN legends l ON a.status_id = l.id
            WHERE e.organization_id = ?
        ", [$organizationId])->getRowArray();
    }

    public function findAttendanceSummaryPerProgram($organizationId)
    {
        return $this->db->query("
            SELECT 
                u.program,
                COALESCE(SUM(CASE WHEN l.value = 'P' THEN 1 ELSE 0 END), 0) AS Present,
                COALESCE(SUM(CASE WHEN l.value = 'L' THEN 1 ELSE 0 END), 0) AS Late,
                COALESCE(SUM(CASE WHEN l.value = 'E' THEN 1 ELSE 0 END), 0) AS Excused,
                COALESCE(SUM(CASE WHEN a.id IS NULL THEN 1 ELSE 0 END), 0) AS Absent,
                COUNT(DISTINCT e.id) AS TotalEvents,
                ROUND(
                    (
                        COALESCE(SUM(CASE WHEN l.value IN ('P','L','E') THEN 1 ELSE 0 END), 0) * 100.0
                    ) / NULLIF((
                        (SELECT COUNT(*) FROM users u2 WHERE u2.organization_id = e.organization_id AND u2.program = u.program)
                        *
                        COUNT(DISTINCT e.id)
                    ), 0),
                    2
                ) AS AttendanceRate
            FROM events e
            CROSS JOIN users u ON u.organization_id = e.organization_id AND u.role_id IN (1,2)
            LEFT JOIN attendances a ON a.event_id = e.id AND a.user_id = u.id
            LEFT JOIN legends l ON a.status_id = l.id
            WHERE e.organization_id = ?
            GROUP BY u.program
        ", [$organizationId])->getResultArray();
    }

    public function findAttendanceSummaryPerYearLevel($organizationId)
    {
        return $this->db->query("
            SELECT 
                u.year_level,
                COALESCE(SUM(CASE WHEN l.value = 'P' THEN 1 ELSE 0 END), 0) AS Present,
                COALESCE(SUM(CASE WHEN l.value = 'L' THEN 1 ELSE 0 END), 0) AS Late,
                COALESCE(SUM(CASE WHEN l.value = 'E' THEN 1 ELSE 0 END), 0) AS Excused,
                COALESCE(SUM(CASE WHEN a.id IS NULL THEN 1 ELSE 0 END), 0) AS Absent,
                COUNT(DISTINCT e.id) AS TotalEvents,
                ROUND(
                    (
                        COALESCE(SUM(CASE WHEN l.value IN ('P','L','E') THEN 1 ELSE 0 END), 0) * 100.0
                    ) / NULLIF((
                        (SELECT COUNT(*) FROM users u2 WHERE u2.organization_id = e.organization_id AND u2.year_level = u.year_level)
                        *
                        COUNT(DISTINCT e.id)
                    ), 0),
                    2
                ) AS AttendanceRate
            FROM events e
            CROSS JOIN users u ON u.organization_id = e.organization_id AND u.role_id IN (1,2)
            LEFT JOIN attendances a ON a.event_id = e.id AND a.user_id = u.id
            LEFT JOIN legends l ON a.status_id = l.id
            WHERE e.organization_id = ?
            GROUP BY u.year_level
        ", [$organizationId])->getResultArray();
    }
}