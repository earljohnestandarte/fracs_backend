<?php

namespace App\Controllers;

use App\Models\CategoriesModel;
use CodeIgniter\API\ResponseTrait;

class Categories extends BaseController
{
    use ResponseTrait;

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

    public function getCategoriesByOrganization($organizationId)
    {
        $categories = $this->categoriesModel->getCategoriesByOrganization($organizationId);

        if (empty($categories)) {
            return $this->failNotFound("No categories found for Organization ID $organizationId");
        }

        return $this->respond([
            'status'  => 'success',
            'message' => 'Categories retrieved successfully',
            'data'    => $categories
        ]);
    }
}