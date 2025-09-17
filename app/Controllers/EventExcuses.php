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
        $data['excuses'] = $this->excusesModel->findAllExcuses();
        //return $this->response->setJSON($data['excuses']);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Excuses retrieved successfully',
            'data' => $data['excuses']
        ], 200);
    }
    public function store()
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
        $insertId = $this->excusesModel->insertExcuse($data);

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


    public function indexByOrganization()
    {
        $organizationId = $this->request->getGet('organizationId');
        if (!$organizationId) {
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Organization ID is required']
            ], 400);
        }
        $excuses = $this->excusesModel->findExcusesByOrganizationId($organizationId);

        if (empty($excuses)) {
            return $this->response
                ->setStatusCode(200)
                ->setJSON([]);
        }

        //return $this->response->setJSON($excuses);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Excuses retrieved successfully',
            'data' => $excuses
        ], 200);

    }


    public function show($studentId)
    {
        $excuse = $this->excusesModel->findExcusesByStudentId($studentId);    
        if (empty($excuse)) {
            // return $this->response
            //     ->setStatusCode(200)
            //     ->setJSON(['error' => "No excuse found for student ID $studentId"]);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => "No excuse found for student ID $studentId"]
            ], 404);

        }
        //return $this->response->setJSON($excuse);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Excuse retrieved successfully',
            'data' => $excuse
        ], 200);
    }

    public function approveExcuse($excuseId)
    {
        $result = $this->excusesModel->approveExcuse($excuseId);
        if ($result) {
            //return $this->response->setJSON(['status' => 'success', 'message' => 'Excuse approved successfully']);
            return $this ->respond([
                'status' => 'success',
                'messages' => 'Excuse approved successfully',
                'data' => $result
            ], 200);
        } else {
            //return $this->response->setJSON(['status' => 'error', 'message' => 'Failed to approve excuse']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Failed to approve excuse']
            ], 500);
        }
    }

    public function updateStatus($excuseId)
    {
        $data = $this->request->getJSON(true) ?: $this->request->getPost();

        if (!isset($data['status']) || !isset($data['recorded_by'])) {
            // return $this->response->setStatusCode(400)
            //     ->setJSON(['status' => 'error', 'message' => 'Invalid request body.']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Invalid request body.']
            ], 400);

        }

        $excuse = $this->excusesModel->findExcuseById($excuseId);
        if (!$excuse) {
            // return $this->response->setStatusCode(404)
            //     ->setJSON(['status' => 'error', 'message' => 'Excuse not found.']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Excuse not found.']
            ], 404);

        }

        // Update status
        $this->excusesModel->updateExcuseStatus($excuseId, $data['status']);

        // If approved, insert into attendances
        if ($data['status'] === 'approved') {
            try {
                $this->excusesModel->insertAttendanceFromExcuse($excuse, $data['recorded_by']);
            } catch (\Exception $e) {
                // return $this->response->setStatusCode(500)
                //     ->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
                return $this ->respond([
                    'status' => 'error',
                    'messages' => ['error' => $e->getMessage()]
                ], 500);

            }
        }

        //return $this->response->setJSON(['status' => 'success', 'message' => 'Excuse updated.']);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Excuse updated.'
        ], 200);

    }

    public function update($id)
    {
        // Use getPost() for form-data
        $input = $this->request->getPost();
        $files = $this->request->getFiles();

        if (!isset($input['title']) || !isset($input['reason'])) {
            // return $this->response->setStatusCode(400)
            //                     ->setJSON(['status' => 'error', 'message' => 'Title and reason are required']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Title and reason are required']
            ], 400);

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
            // return $this->response->setStatusCode(404)
            //                     ->setJSON(['status' => 'error', 'message' => 'Excuse not found']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Excuse not found']
            ], 404);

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
            // return $this->response->setJSON([
            //     'status'  => 'success',
            //     'message' => 'Excuse updated successfully',
            //     'data'    => $this->excusesModel->find($id)
            // ]);
            return $this ->respond([
                'status' => 'success',
                'messages' => 'Excuse updated successfully',
                'data' => $this->excusesModel->find($id)
            ], 200);


        } else {
            // return $this->response->setStatusCode(500)
            //                     ->setJSON(['status' => 'error', 'message' => 'Failed to update excuse']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Failed to update excuse']
            ], 500);

        }
    }
    
    // Delete an excuse
    public function destroy($excuseId)
    {
        $excuse = $this->excusesModel->findExcuseById($excuseId);

        if (!$excuse) {
            // return $this->response
            //     ->setStatusCode(404)
            //     ->setJSON(['status' => 'error', 'message' => 'Excuse not found']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Excuse not found']
            ], 404);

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
        $deleted = $this->excusesModel->deleteExcuseById($excuseId);

        if ($deleted) {
            //return $this->response->setJSON(['status' => 'success', 'message' => 'Excuse deleted successfully']);
            return $this ->respond([
                'status' => 'success',
                'messages' => 'Excuse deleted successfully'
            ], 200);

        } else {
            // return $this->response->setStatusCode(500)
            //     ->setJSON(['status' => 'error', 'message' => 'Failed to delete excuse']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Failed to delete excuse']
            ], 500);    

        }
    }

    // Download excuse file
    public function download($excuseId)
    {
        $excuse = $this->excusesModel->findExcuseById($excuseId);

        if (!$excuse || empty($excuse['file_path'])) {
            // return $this->response
            //     ->setStatusCode(404)
            //     ->setJSON(['status' => 'error', 'message' => 'File not found']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'File not found']
            ], 404);

        }

        $files = json_decode($excuse['file_path'], true);

        if (empty($files)) {
            // return $this->response
            //     ->setStatusCode(404)
            //     ->setJSON(['status' => 'error', 'message' => 'File not found']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'File not found']
            ], 404);

        }

        // For simplicity, download the first file
        $filePath = WRITEPATH . $files[0];

        if (!file_exists($filePath)) {
            // return $this->response
            //     ->setStatusCode(404)
            //     ->setJSON(['status' => 'error', 'message' => 'File not found on server']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'File not found on server']
            ], 404);

        }

        // return $this->response->download($filePath, null);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'File download initiated'
        ], 200)->download($filePath, null);

    }

    
    public function view($excuseId)
    {
        $excuse = $this->excusesModel->findExcuseById($excuseId);

        if (!$excuse || empty($excuse['file_path'])) {
            //return $this->response->setStatusCode(404)->setJSON(['status'=>'error','message'=>'File not found']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'File not found']
            ], 404);

        }

        $files = json_decode($excuse['file_path'], true);
        if (empty($files)) {
            //return $this->response->setStatusCode(404)->setJSON(['status'=>'error','message'=>'File not found']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'File not found']
            ], 404);

        }

        $filePath = WRITEPATH . $files[0]; // Make sure this path is correct

        if (!file_exists($filePath)) {
            //return $this->response->setStatusCode(404)->setJSON(['status'=>'error','message'=>'File not found']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'File not found']
            ], 404);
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
