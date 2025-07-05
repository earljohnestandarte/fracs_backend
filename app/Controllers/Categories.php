<?php

namespace App\Controllers;

use App\Models\CategoriesModel;
class Categories extends BaseController
{
    protected $categoriesModel;

    public function __construct()
    {
        $this->categoriesModel = new CategoriesModel();
    }

    public function index()
    {
        $categories = $this->categoriesModel->findAll();
        return $this->response->setJSON($categories);
    }

    public function show($id)
    {
        $category = $this->categoriesModel->find($id);
        if (!$category) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Category with ID $id not found.");
        }
        return $this->response->setJSON($category);
    }
}