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
            return $this->failUnauthorized('Unauthorized');
        }
        
        $jwt = new \App\Libraries\JWTService();
        $data = $jwt->decodeToken($token);  // note: decode only, no need to re-validate
        
        if (!$data || !isset($data->userId)) {
            return $this->failUnauthorized('Unauthorized');
        }

        $userId = $data->userId;

        $notifications = $this->notificationsModel->getNotifications($userId);

        return $this->respond($notifications);
    }
    


    public function show($id)
    {
        $notification = $this->notificationsModel->getNotificationById($id);

        if (!$notification) {
            return $this->failNotFound("Notification with ID $id not found");
        }

        return $this->respond($notification);
    }
}
