<?php

namespace App\Controllers;

use App\Models\NotificationsModel;
use CodeIgniter\API\ResponseTrait;

class Notifications extends BaseController
{
    use ResponseTrait;

    protected $notificationsModel;

    public function __construct()
    {
        $this->notificationsModel = new NotificationsModel();
    }

    public function index()
    {
        $authHeader = $this->request->getHeaderLine('Authorization');
        
        $token = str_replace('Bearer ', '', $authHeader);
        if (!$token) {
            //return $this->failUnauthorized('Unauthorized');
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Unauthorized']
            ], 401);

        }
        
        $jwt = new \App\Libraries\JWTService();
        $data = $jwt->decodeToken($token);  // note: decode only, no need to re-validate
        
        if (!$data || !isset($data->userId)) {
            //return $this->failUnauthorized('Unauthorized');
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Unauthorized']
            ], 401);

        }

        $userId = $data->userId;

        $notifications = $this->notificationsModel->findNotifications($userId);

        //return $this->respond($notifications);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Notifications retrieved successfully',
            'data' => $notifications
        ], 200);

    }
    


    public function show($id)
    {
        $notification = $this->notificationsModel->findNotificationById($id);

        if (!$notification) {
            //return $this->failNotFound("Notification with ID $id not found");
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => "Notification with ID $id not found"]
            ], 404);

        }

        //return $this->respond($notification);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Notification retrieved successfully',
            'data' => $notification
        ], 200);
        
    }
}
