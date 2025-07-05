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
        return view('events/index', $data);
    }

    public function show($id)
    {
        $data['event'] = $this->eventsModel->getEventById($id);
        if (!$data['event']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Event with ID $id not found");
        }
        return view('events/show', $data);
    }
}