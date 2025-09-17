<?php

namespace App\Controllers;

use App\Models\AttendancesModel;
use CodeIgniter\API\ResponseTrait;
use App\Models\EventsModel;
use App\Models\LegendsModel;
use App\Models\UsersModel;

class Attendances extends BaseController
{
    protected $attendanceModel;
    protected $userModel;
    protected $eventsModel;
    use ResponseTrait;

    public function __construct()
    {
        $this->attendanceModel = new AttendancesModel();
        $this->userModel = new UsersModel();
        $this->eventsModel = new EventsModel();
    }

    public function index()
    {
        $attendances = $this->attendanceModel->findAll();
        //return $this->response->setJSON($attendances);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Attendances retrieved successfully',
            'data' => $attendances
        ], 200);
    }

    public function show($id)
    {
        $attendance = $this->attendanceModel->find($id);
        if (!$attendance) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Attendance with ID $id not found.");
        }
        //return $this->response->setJSON($attendance);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Attendance retrieved successfully',
            'data' => $attendance
        ], 200);
    }

    public function store()
    {
        $input = $this->request->getJSON(true);

        $userId     = $input['userId'] ?? null;
        $eventId    = $input['eventId'] ?? null;
        $remarks    = $input['remarks'] ?? null;
        $recordedBy = $input['recordedBy'] ?? null;


        if (!$userId || !$eventId) {
            return $this->respond([
                'status'  => 400,
                'error'   => true,
                'message' => 'userId and eventId are required'
            ], 400);
        }

        // Check if attendance already exists
        if ($this->attendanceModel->exists($userId, $eventId)) {
            // If exists but timeout is null, update timeout
            $attendance = $this->attendanceModel->where('user_id', $userId)
                                                ->where('event_id', $eventId)
                                                ->first();

            if (empty($attendance['timeout'])) {
                $this->attendanceModel->markTimeout($userId, $eventId);
                return $this->respond([
                    'status'  => 'success',
                    'message' => 'Timeout recorded successfully',
                    'attendance_id' => $attendance['id']
                ]);
            }

            return $this->respond([
                'status'  => 'info',
                'message' => 'Attendance already marked with timeout',
                'attendance_id' => $attendance['id']
            ], 200);
        }


        // Get event details

        $eventData = $this->eventsModel->findEventById($eventId);
        if (empty($eventData)) {
            //return $this->failNotFound("Event not found with ID: $eventId");
            return $this->respond([
                'status' => 'error',
                'messages' => ['error' => "Event not found with ID: $eventId"]
            ], 404);

        }
        $event = $eventData[0]; // since getEventById returns array

        // Get organization legends
        $organizationId = $event['organization_id'] ?? 1;
        $legendsModel = new LegendsModel();
        $legends = $legendsModel->findOrganizationLegends($organizationId);

        $legendMap = [];
        foreach ($legends as $legend) {
            $legendMap[strtolower($legend['name'])] = $legend['id'];
        }

        // Determine status (Late if 30+ min after start)
        $currentTime = new \DateTime();
        $eventStart   = new \DateTime($event['start_date'] . ' ' . $event['start_time']);
        $minutesLate  = ($eventStart->diff($currentTime)->h * 60) + $eventStart->diff($currentTime)->i;

        $statusId = ($minutesLate >= 30) ? $legendMap['late'] : $legendMap['present'];

        // Insert attendance
        $insertedId = $this->attendanceModel->insert([
            'user_id'     => $userId,
            'event_id'    => $eventId,
            'status_id'   => $statusId,
            'remarks'     => $remarks,
            'recorded_by' => $recordedBy,
            'timein'   => $currentTime->format('Y-m-d H:i:s'),
        ]);

        if (!$insertedId) {
            //return $this->fail('Failed to mark attendance', 500);
            return $this->respond([
                'status' => 'error',
                'messages' => ['error' => 'Failed to mark attendance']
            ], 500);

        }

        // return $this->respond([
        //     'status'        => 'success',
        //     'message'       => 'Attendance marked successfully',
        //     'attendance_id' => $insertedId
        // ]);
        return $this->respond([
            'status' => 'success',
            'messages' => 'Attendance marked successfully',
            'data' => ['attendance_id' => $insertedId]
        ], 200);

    }

    public function indexByStudent()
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

        $studentExists = $this->userModel->existsInOrganization($studentId, $organizationId);

        if (!$studentExists) {
            return $this->respond([
                'status' => 'error',
                'messages' => ['error' => "Student with ID $studentId does not exist in Organization ID $organizationId"]
            ], 404);
        }

        $events  = $this->attendanceModel->findWithEventsByStudent($studentId, $organizationId);
        $legends = $this->attendanceModel->findStatusLegendsByOrganization($organizationId);

        // return $this->respond([
        //     'events'  => $events,
        //     'legends' => $legends
        // ]);
        return $this->respond([
            'status'  => 'success',
            'message' => 'Data retrieved successfully',
            'data'    => [
                'events'  => $events,
                'legends' => $legends
            ]
        ], 200);

    }

    public function indexByOrganization()
    {
        $organizationId = $this->request->getGet('organizationId');
            if(!$organizationId){
                return $this->respond([
                    'status' => 'error',
                    'messages' => ['error' => 'Organization ID is required']
                ], 400);
    

            }
        error_log("THIS IS THE ORGANIZATION ID RECEIVED: $organizationId");
        $attendances = $this->attendanceModel->findByOrganization($organizationId);

        if(empty($attendances)){
            //return $this->failNotFound("No attendances found for Organization ID: $organizationId");
            return $this->respond([
                'status' => 'error',
                'messages' => ['error' => "No attendances found for Organization ID: $organizationId"]
            ], 404);

        }
        

        // return $this->respond([
        //     'status' => 'success',
        //     'message' => 'Attendances retrieved successfully',
        //     'data' => $attendances,
        // ]);
        return $this->respond([
            'status' => 'success',
            'messages' => 'Attendances retrieved successfully',
            'data' => $attendances
        ], 200);
        
    }

    public function indexByEvent()
    {   
        $organizationId = $this->request->getGet('organizationId');
        $eventId = $this->request->getGet('eventId');

        if(!$organizationId || !$eventId){
            return $this->respond([
                'status' => 'error',
                'messages' => ['error' => 'Organization ID and Event ID are required']
            ], 400);

        }

        $data = $this->attendanceModel->findByEvent($organizationId, $eventId);
        
        //return $this->respond($data);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Attendances retrieved successfully',
            'data' => $data
        ], 200);

    }
    
    public function summaryByStudent($studentId)
    {
        $organizationId = $this->request->getGet('organizationId');

        if (!$studentId || !$organizationId) {
            return $this->respond([
                'status' => 400,
                'error' => true,
                'messages' => ['studentId and organizationId are required']
            ], 400);
        }

        $studentExists = $this->userModel->existsInOrganization($studentId, $organizationId);

        if (!$studentExists) {
            return $this->respond([
                'status' => 'error',
                'messages' => ['error' => "Student with ID $studentId does not exist in Organization ID $organizationId"]
            ], 404);
        }

        $summary = $this->attendanceModel->findAttendanceSummaryByStudent($studentId, $organizationId);

        return $this->respond([
            'status'  => 'success',
            'message' => 'Summary retrieved successfully',
            'data'    => $summary
        ], 200);
    }

    public function recentByStudent($studentId)
    {
        $organizationId = $this->request->getGet('organizationId');

        if (!$studentId || !$organizationId) {
            return $this->respond([
                'status' => 400,
                'error' => true,
                'messages' => ['studentId and organizationId are required']
            ], 400);
        }

        $studentExists = $this->userModel->existsInOrganization($studentId, $organizationId);

        if (!$studentExists) {
            return $this->respond([
                'status' => 'error',
                'messages' => ['error' => "Student with ID $studentId does not exist in Organization ID $organizationId"]
            ], 404);
        }

        $recentAttendances = $this->attendanceModel->findRecentAttendancesByStudent($studentId, $organizationId);

        return $this->respond([
            'status'  => 'success',
            'message' => 'Recent attendances retrieved successfully',
            'data'    => $recentAttendances
        ], 200);
    }

    public function summaryByOrganization()
    {
        $organizationId = $this->request->getGet('organizationId');

        if (!$organizationId) {
            return $this->respond([
                'status' => 400,
                'error' => true,
                'messages' => ['organizationId is required']
            ], 400);
        }

        error_log("THIS IS THE ORGANIZATION ID RECEIVED IN SUMMARY: $organizationId");

        $summary = $this->attendanceModel->findAttendanceSummaryByOrganization($organizationId);

        return $this->respond([
            'status'  => 'success',
            'message' => 'Summary retrieved successfully',
            'data'    => $summary
        ], 200);
    }

    public function summaryPerProgram()
    {
        $organizationId = $this->request->getGet('organizationId');

        if (!$organizationId) {
            return $this->respond([
                'status' => 400,
                'error' => true,
                'messages' => ['organizationId is required']
            ], 400);
        }

        $summary = $this->attendanceModel->findAttendanceSummaryPerProgram($organizationId);

        return $this->respond([
            'status'  => 'success',
            'message' => 'Summary retrieved successfully',
            'data'    => $summary
        ], 200);
    }

    public function summaryPerYearLevel()
    {
        $organizationId = $this->request->getGet('organizationId');

        if (!$organizationId) {
            return $this->respond([
                'status' => 400,
                'error' => true,
                'messages' => ['organizationId is required']
            ], 400);
        }

        $summary = $this->attendanceModel->findAttendanceSummaryPerYearLevel($organizationId);

        return $this->respond([
            'status'  => 'success',
            'message' => 'Summary retrieved successfully',
            'data'    => $summary
        ], 200);
    }
}