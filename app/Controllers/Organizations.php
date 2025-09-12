<?php

namespace App\Controllers;
use App\Models\OrganizationsModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\API\ResponseTrait;

class Organizations extends BaseController
{
    use ResponseTrait;
    protected $orgModel;

    public function __construct()
    {
        $this->orgModel = new OrganizationsModel();
    }

    public function index()
    {
        $organizations = $this->orgModel->findAll();
        //return $this->response->setJSON($organizations);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Organizations retrieved successfully',
            'data' => $organizations
        ], 200);

    }

    public function show($id)
    {
        $organization = $this->orgModel->find($id);
        if (!$organization) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Organization with ID $id not found.");
        }
        //return $this->response->setJSON($organization);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Organization retrieved successfully',
            'data' => $organization
        ], 200);
        
    }
}