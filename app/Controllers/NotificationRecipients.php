<?php

namespace App\Controllers;

use App\Models\NotificationRecipientsModel;

class NotificationRecipients extends BaseController
{
    protected $notificationRecipientsModel;

    public function __construct()
    {
        $this->notificationRecipientsModel = new NotificationRecipientsModel();
    }

    public function index()
    {
        $data['recipients'] = $this->notificationRecipientsModel->findAll();
        return view('notification_recipients/index', $data);
    }

    public function show($id)
    {
        $recipient = $this->notificationRecipientsModel->find($id);
        if (!$recipient) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Recipient with ID $id not found");
        }
        return view('notification_recipients/show', ['recipient' => $recipient]);
    }
}
