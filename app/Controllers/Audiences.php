<?php

namespace App\Controllers;

use App\Models\AudienceModel;
use CodeIgniter\Api\ResponseTrait;

class Audiences extends BaseController
{
    use ResponseTrait;
    protected $audienceModel;

    public function __construct()
    {
        $this->audienceModel = new AudienceModel();
    }
    public function index()
    {
        // Later: replace with JWT decoded data
        $organizationId = $this->request->getGet('organizationId');
        $roleId         = $this->request->getGet('roleId');

        if ($organizationId && in_array($roleId, [2, 3, 4])) { 
            // Student Officer, Faculty, Adviser can see audiences of their organization
            $audiences = $this->audienceModel->findAudiencesByOrganizationId($organizationId);
        } else if ($roleId == 5) { 
            // Admin can see all audiences
            $audiences = $this->audienceModel->findAllAudiences();
        } else {
            return $this->respond([
                'status'  => 'error',
                'message' => 'You do not have permission to view audiences.',
            ], 403);
        }

        return $this->respond([
            'status'  => 'success',
            'message' => 'Audiences retrieved successfully',
            'data'    => $audiences
        ]);
    }


    public function show($organizationId)
    {
        if(!$organizationId){
            //return $this->response->setStatusCode(400)->setJSON(['error' => 'Organization ID is required']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Organization ID is required']
            ], 400); 
        }

        $data['audiences'] = $this->audienceModel->findAudiencesByOrganizationId($organizationId);

        if (empty($data['audiences'])) {
            //return $this->response->setStatusCode(404)->setJSON(['error' => "No audiences found for organization ID $organizationId"]);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => "No audiences found for organization ID $organizationId"]
            ], 404); 
        }

        //return $this->response->setJSON($data['audiences']);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Audiences retrieved successfully',
            'data' => $data['audiences']
        ], 200);
    }

    public function store($organizationId)
    {
        if(!$organizationId){
            //return $this->response->setStatusCode(400)->setJSON(['error' => 'Organization ID is required']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Organization ID is required']
            ], 400);

        }

        $target = $this->request->getPost('target');    
        $type = $this->request->getPost('type');

        $data = [
            'target' => $target,
            'type' => $type,
            'organization_id' => $organizationId,
        ];

        $this->audienceModel->createAudience($data);
    }

    public function update($organizationId, $audienceId)
    {
        if(!$organizationId || !$audienceId){
           // return $this->response->setStatusCode(400)->setJSON(['error' => 'Organization ID and Audience ID are required']);
           return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Organization ID and Audience ID are required']
            ], 400);

        }

        $target = $this->request->getPost('target');    
        $type = $this->request->getPost('type');

        $data = [
            'target' => $target,
            'type' => $type,
            'organization_id' => $organizationId,
        ];

        if ($this->audienceModel->updateAudience($audienceId, $data)) {
            //return $this->response->setJSON(['status' => 'success', 'message' => 'Audience updated successfully']);
            return $this ->respond([
                'status' => 'success',
                'messages' => 'Audience updated successfully'
            ], 200);


        } else {
            //return $this->response->setStatusCode(500)->setJSON(['error' => 'Failed to update audience']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Failed to update audience']
            ], 500);

        }
    }

    public function destroy($organizationId, $audienceId)
    {
        if(!$organizationId || !$audienceId){
            //return $this->response->setStatusCode(400)->setJSON(['error' => 'Organization ID and Audience ID are required']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Organization ID and Audience ID are required']
            ], 400);

            
        }

        if ($this->audienceModel->deleteAudience($audienceId)) {
            //return $this->response->setJSON(['status' => 'success', 'message' => 'Audience deleted successfully']);
            return $this ->respond([
                'status' => 'success',
                'messages' => 'Audience deleted successfully'
            ], 200);


        } else {
            //return $this->response->setStatusCode(500)->setJSON(['error' => 'Failed to delete audience']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Failed to delete audience']
            ], 500);

        }
    }
}