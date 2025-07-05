<?php

namespace App\Controllers;
use App\Models\OrganizationsModel;
use CodeIgniter\HTTP\ResponseInterface;

class Organizations extends BaseController
{
    protected $orgModel;

    public function __construct()
    {
        $this->orgModel = new OrganizationsModel();
    }

    public function index()
    {
        $organizations = $this->orgModel->findAll();
        return $this->response->setJSON($organizations);
    }

    public function show($id)
    {
        $organization = $this->orgModel->find($id);
        if (!$organization) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Organization with ID $id not found.");
        }
        return $this->response->setJSON($organization);
    }
}