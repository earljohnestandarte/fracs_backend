<?php

namespace App\Models;
use CodeIgniter\Model;
class NotificationsModel extends Model
{
    protected $table = 'notifications';

    public function getNotifications($userId)
    {
        return $this->where('user_id', $userId)->findAll();
    }

    public function getNotificationById($id)
    {
        return $this->where('id', $id)->first();
    }
}