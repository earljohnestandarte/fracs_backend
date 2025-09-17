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
        //return $this->response->setJSON($categories);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Categories retrieved successfully',
            'data' => $categories
        ], 200);
    }

    public function show($id)
    {
        $category = $this->categoriesModel->find($id);
        if (!$category) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Category with ID $id not found.");
        }
        //return $this->response->setJSON($category);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Category retrieved successfully',
            'data' => $category
        ], 200);
    }

    public function indexByOrganization()
    {
        $organizationId = $this->request->getGet('organizationId');
        if (!$organizationId) {
            //return $this->failValidationError('Organization ID is required');
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Organization ID is required']
            ], 400);
        }
        
        $categories = $this->categoriesModel->findCategoriesByOrganizationId($organizationId);

        if (empty($categories)) {
            //return $this->failNotFound("No categories found for Organization ID $organizationId");
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => "No categories found for Organization ID $organizationId"]
            ], 404);
        }

        return $this->respond([
            'status'  => 'success',
            'message' => 'Categories retrieved successfully',
            'data'    => $categories
        ]);
    }
}