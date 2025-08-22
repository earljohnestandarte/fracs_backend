<?php

namespace App\Controllers;

use App\Models\AudienceModel;

class Audiences extends BaseController
{
    protected $audienceModel;

    public function __construct()
    {
        $this->audienceModel = new AudienceModel();
    }
    public function index()
    {
        $data['audiences'] = $this->audienceModel->getAllAudiences();
        return $this->response->setJSON($data['audiences']);
    }

    public function show($organizationId)
    {
        if(!$organizationId){
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Organization ID is required']);
        }

        $data['audiences'] = $this->audienceModel->getAudienceByOrganizationId($organizationId);

        if (empty($data['audiences'])) {
            return $this->response->setStatusCode(404)->setJSON(['error' => "No audiences found for organization ID $organizationId"]);
        }
        return $this->response->setJSON($data['audiences']);
    }

    public function create($organizationId)
    {
        if(!$organizationId){
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Organization ID is required']);
        }

        $target = $this->request->getPost('target');    
        $type = $this->request->getPost('type');

        $data = [
            'target' => $target,
            'type' => $type,
            'organization_id' => $organizationId,
        ];

        $this->audienceModel->createAudiencePerDepartment($data);
    }

    public function update($organizationId, $audienceId)
    {
        if(!$organizationId || !$audienceId){
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Organization ID and Audience ID are required']);
        }

        $target = $this->request->getPost('target');    
        $type = $this->request->getPost('type');

        $data = [
            'target' => $target,
            'type' => $type,
            'organization_id' => $organizationId,
        ];

        if ($this->audienceModel->updateAudiencePerOrganization($audienceId, $data)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Audience updated successfully']);
        } else {
            return $this->response->setStatusCode(500)->setJSON(['error' => 'Failed to update audience']);
        }
    }

    public function delete($organizationId, $audienceId)
    {
        if(!$organizationId || !$audienceId){
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Organization ID and Audience ID are required']);
        }

        if ($this->audienceModel->deleteAudiencePerOrganization($audienceId)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Audience deleted successfully']);
        } else {
            return $this->response->setStatusCode(500)->setJSON(['error' => 'Failed to delete audience']);
        }
    }
}