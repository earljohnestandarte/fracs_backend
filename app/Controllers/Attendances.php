<?php

namespace App\Controllers;

use App\Models\AttendancesModel;
use CodeIgniter\API\ResponseTrait;

class Attendances extends BaseController
{
    protected $attendanceModel;
    use ResponseTrait;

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

    public function getByStudentAndOrganization()
    {
        $studentId = $this->request->getGet('studentId');
        $organizationId = $this->request->getGet('organizationId');

        if (!$studentId || !$organizationId) {
            return $this->respond([
                'status' => 400,
                'error' => true,
                'messages' => ['studentId and organizationId are required']
            ], 400);
        }

        $events  = $this->attendanceModel->getAttendanceWithEvents($studentId, $organizationId);
        $legends = $this->attendanceModel->getStatusLegends($organizationId);

        return $this->respond([
            'events'  => $events,
            'legends' => $legends
        ]);
    }

}