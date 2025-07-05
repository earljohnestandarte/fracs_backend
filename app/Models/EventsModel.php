<?php

namespace App\Models;
use CodeIgniter\Model;

class EventsModel extends Model
{
    protected $table = 'events';

    public function getEvents()
    {
        return $this->findAll();
    }

    public function getEventById($id)
    {
        return $this->where('id', $id)->first();
    }

    public function getEventsByCategory($categoryId)
    {
        return $this->where('category_id', $categoryId)->findAll();
    }
}