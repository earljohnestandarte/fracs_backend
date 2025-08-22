<?php

namespace App\Controllers;

use App\Models\EventsModel;

class Events extends BaseController
{
    protected $eventsModel;

    public function __construct()
    {
        $this->eventsModel = new EventsModel();
    }

    public function index()
    {
        $data['events'] = $this->eventsModel->getEvents();
        return $this->response->setJSON($data['events']);
    }

    public function show($id)
    {
        $data['event'] = $this->eventsModel->getEventById($id);
        if (!$data['event']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Event with ID $id not found");
        }
        return $this->response->setJSON($data['event']);
    }

    public function getEventsByOrganization($organizationId)
    {
        $data['events'] = $this->eventsModel->getEventsByOrganization($organizationId);
        if (empty($data['events'])) {
            return $this->response->setStatusCode(404)->setJSON(['error' => "No events found for organization ID $organizationId"]);
        }
        return $this->response->setJSON($data['events']);
    }

    public function createEvent($organizationId, $userId)
    {
        if($userId == null || $organizationId == null){
            return $this->response->setStatusCode(400)->setJSON(['status' => 'error', 'message' => 'User ID and Organization ID are required']);
        }

        if($userId == 1){
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'You do not have permission to create events']);
        }

        $title = $this->request->getPost('title');
        $description = $this->request->getPost('description');
        $location = $this->request->getPost('location');
        $startDate = $this->request->getPost('start_date');
        $endDate = $this->request->getPost('end_date');
        $startTime = $this->request->getPost('start_time');
        $endTime = $this->request->getPost('end_time');
        $categoryId = $this->request->getPost('category_id');
        $importanceId = $this->request->getPost('importance_id');

        $data = [
            'title'           => $title,
            'description'     => $description,
            'location'        => $location,
            'start_date'            => $startDate,
            'end_date'              => $endDate,
            'start_time'            => $startTime,
            'end_time'              => $endTime,
            'category_id'    => $categoryId,
            'created_by'      => $userId,
            'organization_id' => $organizationId,
            'importance_id'  => $importanceId,
        ];

        $insertId = $this->eventsModel->createEvent($data);

        if ($insertId) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Event created successfully', 'event_id' => $insertId]);
        } else {
            return $this->response->setStatusCode(500)->setJSON(['status' => 'error', 'message' => 'Failed to create event']);
        }
    }

    
}