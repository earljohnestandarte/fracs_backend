<?php

namespace App\Controllers;

use App\Models\NotificationRecipientsModel;
use CodeIgniter\Api\ResponseTrait;

class NotificationRecipients extends BaseController
{
    use ResponseTrait;
    protected $notificationRecipientsModel;

    public function __construct()
    {
        $this->notificationRecipientsModel = new NotificationRecipientsModel();
    }

    public function index()
    {
        $data['recipients'] = $this->notificationRecipientsModel->findAll();
        //return view('notification_recipients/index', $data);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Recipients retrieved successfully',
            'data' => $data['recipients']
        ], 200);

    }

    public function show($id)
    {
        $recipient = $this->notificationRecipientsModel->find($id);
        if (!$recipient) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Recipient with ID $id not found");
        }
        //return view('notification_recipients/show', ['recipient' => $recipient]);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Recipient retrieved successfully',
            'data' => $recipient
        ], 200);
        
    }
}
