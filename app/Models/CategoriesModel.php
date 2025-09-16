<?php

namespace App\Models;
use CodeIgniter\Model;

class CategoriesModel extends Model
{
    protected $table = 'categories';

    public function getCategories()
    {
        return $this->findAll();
    }

    public function getCategoryById($id)
    {
        return $this->where('id', $id)->first();
    }

    public function findCategoriesByOrganizationId($organizationId)
    {
        return $this->where('organization_id', $organizationId)->findAll();
    }
}