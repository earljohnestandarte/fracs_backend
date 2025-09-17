<?php

namespace App\Controllers;

use App\Models\EventImportancesModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\RequestTrait;

class EventImportances extends BaseController
{
    protected $eventImportancesModel;

    use ResponseTrait;

    public function __construct()
    {
        $this->eventImportancesModel = new EventImportancesModel();
    }

    public function index()
    {
        $data['event_importances'] = $this->eventImportancesModel->findEventImportances();
        //return $this->response->setJSON($data['event_importances']);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Event Importances retrieved successfully',
            'data' => $data['event_importances']
        ], 200);

    }

    public function show($id)
    {
        $data['event_importance'] = $this->eventImportancesModel->findEventImportanceById($id);
        if (!$data['event_importance']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Event Importance with ID $id not found");
        }
        //return $this->response->setJSON($data['event_importance']);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Event Importance retrieved successfully',
            'data' => $data['event_importance']
        ], 200);

    }

    public function indexByOrganization()
    {
        $organizationId = $this->request->getGet('organizationId');
        if (!$organizationId) {
            //return $this->failValidationError('Organization ID is required');
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Organization ID is required']
            ], 400);
        }
        $event_importances = $this->eventImportancesModel->findEventImportancesByOrganization($organizationId);

        if(empty($event_importances)){
            //return $this->failNotFound("No importances found for Organization ID $organizationId");
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => "No importances found for Organization ID $organizationId"]
            ], 404);
            
        }

        return $this->respond([
            'status'  => 'success',
            'message' => 'Categories retrieved successfully',
            'data'    => $event_importances
        ]);
    }
}
