<?php

namespace App\Controllers;

use App\Models\EventImportancesModel;

class EventImportances extends BaseController
{
    protected $eventImportancesModel;

    public function __construct()
    {
        $this->eventImportancesModel = new EventImportancesModel();
    }

    public function index()
    {
        $data['event_importances'] = $this->eventImportancesModel->getEventImportances();
        return $this->response->setJSON($data['event_importances']);
    }

    public function show($id)
    {
        $data['event_importance'] = $this->eventImportancesModel->getEventImportanceById($id);
        if (!$data['event_importance']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Event Importance with ID $id not found");
        }
        return $this->response->setJSON($data['event_importance']);
    }
}
