<?php

namespace App\Controllers;

use App\Models\LegendsModel;

class Legends extends BaseController
{
    protected $legendsModel;

    public function __construct()
    {
        $this->legendsModel = new LegendsModel();
    }

    public function index()
    {
        $data['legends'] = $this->legendsModel->getLegends();
        return view('legends/index', $data);
    }

    public function show($id)
    {
        $data['legend'] = $this->legendsModel->getLegendById($id);
        if (!$data['legend']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Legend with ID $id not found");
        }
        return view('legends/show', $data);
    }
}   