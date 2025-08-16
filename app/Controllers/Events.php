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
}