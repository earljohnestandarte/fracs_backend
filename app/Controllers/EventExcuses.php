<?php

namespace App\Controllers;

use App\Models\EventExcuseModel;
use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\HTTP\ResponseInterface;

class EventExcuses extends BaseController
{
    protected $excusesModel;

    use ResponseTrait;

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
                ->setStatusCode(200)
                ->setJSON([]);
        }

        return $this->response->setJSON($excuses);
    }


    public function getExcuseByStudentId($studentId)
    {
        $excuse = $this->excusesModel->getExcuseByStudentId($studentId);    
        if (empty($excuse)) {
            return $this->response
                ->setStatusCode(200)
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

    public function updateStatus($excuseId)
    {
        $data = $this->request->getJSON(true) ?: $this->request->getPost();

        if (!isset($data['status']) || !isset($data['recorded_by'])) {
            return $this->response->setStatusCode(400)
                ->setJSON(['status' => 'error', 'message' => 'Invalid request body.']);
        }

        $excuse = $this->excusesModel->getExcuse($excuseId);
        if (!$excuse) {
            return $this->response->setStatusCode(404)
                ->setJSON(['status' => 'error', 'message' => 'Excuse not found.']);
        }

        // Update status
        $this->excusesModel->updateStatus($excuseId, $data['status']);

        // If approved, insert into attendances
        if ($data['status'] === 'approved') {
            try {
                $this->excusesModel->insertAttendance($excuse, $data['recorded_by']);
            } catch (\Exception $e) {
                return $this->response->setStatusCode(500)
                    ->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
            }
        }

        return $this->response->setJSON(['status' => 'success', 'message' => 'Excuse updated.']);
    }

    public function update($id)
    {
        // Use getPost() for form-data
        $input = $this->request->getPost();
        $files = $this->request->getFiles();

        if (!isset($input['title']) || !isset($input['reason'])) {
            return $this->response->setStatusCode(400)
                                ->setJSON(['status' => 'error', 'message' => 'Title and reason are required']);
        }

        $uploadedFiles = [];
        if ($files && isset($files['excuse_file'])) {
            foreach ($files['excuse_file'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move(WRITEPATH . 'uploads/excuses/', $newName);
                    $uploadedFiles[] = 'uploads/excuses/' . $newName;
                }
            }
        }

        $excuse = $this->excusesModel->find($id);
        if (!$excuse) {
            return $this->response->setStatusCode(404)
                                ->setJSON(['status' => 'error', 'message' => 'Excuse not found']);
        }

        $existingFiles = $excuse['file_path'] ? json_decode($excuse['file_path'], true) : [];
        $allFiles = array_merge($existingFiles, $uploadedFiles);

        $data = [
            'title'     => $input['title'],
            'reason'    => $input['reason'],
            'file_path' => json_encode($allFiles),
            'status'    => $excuse['status'],
        ];

        $updated = $this->excusesModel->update($id, $data);

        if ($updated) {
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Excuse updated successfully',
                'data'    => $this->excusesModel->find($id)
            ]);
        } else {
            return $this->response->setStatusCode(500)
                                ->setJSON(['status' => 'error', 'message' => 'Failed to update excuse']);
        }
    }
    
    // Delete an excuse
    public function delete($excuseId)
    {
        $excuse = $this->excusesModel->getExcuse($excuseId);

        if (!$excuse) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON(['status' => 'error', 'message' => 'Excuse not found']);
        }

        // Delete associated files from the server
        if (!empty($excuse['file_path'])) {
            $files = json_decode($excuse['file_path'], true);
            if (is_array($files)) {
                foreach ($files as $file) {
                    $fullPath = WRITEPATH . $file;
                    if (file_exists($fullPath)) {
                        unlink($fullPath);
                    }
                }
            }
        }

        // Delete from database
        $deleted = $this->excusesModel->deleteExcuse($excuseId);

        if ($deleted) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Excuse deleted successfully']);
        } else {
            return $this->response->setStatusCode(500)
                ->setJSON(['status' => 'error', 'message' => 'Failed to delete excuse']);
        }
    }

    // Download excuse file
    public function downloadFile($excuseId)
    {
        $excuse = $this->excusesModel->getExcuse($excuseId);

        if (!$excuse || empty($excuse['file_path'])) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON(['status' => 'error', 'message' => 'File not found']);
        }

        $files = json_decode($excuse['file_path'], true);

        if (empty($files)) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON(['status' => 'error', 'message' => 'File not found']);
        }

        // For simplicity, download the first file
        $filePath = WRITEPATH . $files[0];

        if (!file_exists($filePath)) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON(['status' => 'error', 'message' => 'File not found on server']);
        }

        return $this->response->download($filePath, null);
    }

    
    public function viewFile($excuseId)
    {
        $excuse = $this->excusesModel->getExcuse($excuseId);

        if (!$excuse || empty($excuse['file_path'])) {
            return $this->response->setStatusCode(404)->setJSON(['status'=>'error','message'=>'File not found']);
        }

        $files = json_decode($excuse['file_path'], true);
        if (empty($files)) {
            return $this->response->setStatusCode(404)->setJSON(['status'=>'error','message'=>'File not found']);
        }

        $filePath = WRITEPATH . $files[0]; // Make sure this path is correct

        if (!file_exists($filePath)) {
            return $this->response->setStatusCode(404)->setJSON(['status'=>'error','message'=>'File not found']);
        }

        // Manually serve the file
        $mime = mime_content_type($filePath);
        header('Content-Type: ' . $mime);
        header('Content-Disposition: inline; filename="' . basename($filePath) . '"');
        header('Content-Length: ' . filesize($filePath));
        readfile($filePath);
        exit;
    }
}
