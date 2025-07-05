<?php

namespace App\Controllers;

use App\Models\LogsModel;

class Logs extends BaseController
{
    protected $logsModel;

    public function __construct()
    {
        $this->logsModel = new LogsModel();
    }

    public function index()
    {
        $data['logs'] = $this->logsModel->getLogs();
        return view('logs/index', $data);
    }

    public function show($id)
    {
        $data['log'] = $this->logsModel->getLogById($id);
        if (!$data['log']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Log with ID $id not found");
        }
        return view('logs/show', $data);
    }
}