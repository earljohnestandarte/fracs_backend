<?php

namespace App\Models;
use CodeIgniter\Model;
class NotificationsModel extends Model
{
    protected $table = 'notifications';

    public function findNotifications($userId)
    {
        return $this->where('user_id', $userId)->findAll();
    }

    public function findNotificationById($id)
    {
        return $this->where('id', $id)->first();
    }
}