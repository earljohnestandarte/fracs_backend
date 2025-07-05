<?php

namespace App\Models;

use CodeIgniter\Model;
class NotificationRecipientsModel extends Model
{
    protected $table = 'notification_recipients';
    
    public function getNotificationRecipients()
    {
        return $this->findAll();
    }
    public function getNotificationRecipientById($id)
    {
        return $this->where('id', $id)->first();
    }
}