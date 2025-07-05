<?php

namespace App\Controllers;

use App\Models\AttendancesModel;
class Attendances extends BaseController
{
    protected $attendanceModel;

    public function __construct()
    {
        $this->attendanceModel = new AttendancesModel();
    }

    public function index()
    {
        $attendances = $this->attendanceModel->findAll();
        return $this->response->setJSON($attendances);
    }

    public function show($id)
    {
        $attendance = $this->attendanceModel->find($id);
        if (!$attendance) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Attendance with ID $id not found.");
        }
        return $this->response->setJSON($attendance);
    }
}