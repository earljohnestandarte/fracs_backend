<?php

namespace App\Controllers;

use App\Models\EventExcuseModel;
use CodeIgniter\RESTful\ResourceController;

class EventExcuses extends BaseController
{
    protected $excusesModel;

    public function __construct()
    {
        $this->excusesModel = new EventExcuseModel();
    }

    public function index()
    {
        $data['excuses'] = $this->excusesModel->getAllExcuses();
        return $this->response->setJSON($data['excuses']);
    }
    public function submit()
    {
        // Get POST data
        $event_id = $this->request->getPost('event_id');
        $user_id = $this->request->getPost('user_id');
        $title = $this->request->getPost('title');
        $reason = $this->request->getPost('reason');

        // Handle uploaded files
        $filePaths = [];
        $files = $this->request->getFiles();

        if (!empty($files['excuse_file'])) {
            foreach ($files['excuse_file'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move(WRITEPATH . 'uploads/excuses', $newName);
                    $filePaths[] = 'uploads/excuses/' . $newName;
                }
            }
        }

        // Convert file paths to JSON for storing multiple files
        $filePathJson = !empty($filePaths) ? json_encode($filePaths) : null;

        // Prepare data
        $data = [
            'event_id'   => $event_id,
            'user_id'    => $user_id,
            'title'      => $title,
            'reason'     => $reason,
            'file_path'  => $filePathJson,
            'created_at' => date('Y-m-d H:i:s'),
        ];

        // Save to DB via model
        $insertId = $this->excusesModel->saveExcuse($data);

        if ($insertId) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Excuse submitted successfully',
                'id' => $insertId
            ]);
        } else {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Failed to submit excuse'
            ]);
        }
    }


    public function getExcusesByOrganization($organizationId)
    {
        $excuses = $this->excusesModel->getExcusesByOrganizationId($organizationId);

        if (empty($excuses)) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON(['error' => "No excuses found for organization ID $organizationId"]);
        }

        return $this->response->setJSON($excuses);
    }

    public function getExcuseByStudentId($studentId)
    {
        $excuse = $this->excusesModel->getExcuseByStudentId($studentId);    
        if (empty($excuse)) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON(['error' => "No excuse found for student ID $studentId"]);
        }
        return $this->response->setJSON($excuse);
    }

    public function approveExcuse($excuseId)
    {
        $result = $this->excusesModel->approveExcuse($excuseId);
        if ($result) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Excuse approved successfully']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to approve excuse']);
        }
    }

}
