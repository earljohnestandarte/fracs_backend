<?php

namespace App\Controllers;
use CodeIgniter\Api\ResponseTrait;
use App\Models\LogsModel;

class Logs extends BaseController
{
    use ResponseTrait;
    protected $logsModel;

    public function __construct()
    {
        $this->logsModel = new LogsModel();
    }

    public function index()
    {
        $data['logs'] = $this->logsModel->findLogs();
        //return view('logs/index', $data);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Logs retrieved successfully',
            'data' => $data['logs']
        ], 200);

    }

    public function show($id)
    {
        $data['log'] = $this->logsModel->findLogById($id);
        if (!$data['log']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Log with ID $id not found");
        }
        //return view('logs/show', $data);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Log retrieved successfully',
            'data' => $data['log']
        ], 200);
        
    }
}