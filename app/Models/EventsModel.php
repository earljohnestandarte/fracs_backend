<?php

namespace App\Models;
use CodeIgniter\Model;

class EventsModel extends Model
{
    protected $table = 'events';

    public function getEvents()
    {
        return $this->select('
                events.id,
                events.title,
                events.description,
                events.location,
                events.start_date,
                events.end_date,
                events.start_time,
                events.end_time,
                categories.category_name AS category,
                users.email AS created_by,
                organizations.organization_name AS organization,
                event_importances.name AS importance
            ')
            ->join('categories', 'categories.id = events.category_id', 'left')
            ->join('users', 'users.id = events.created_by', 'left')
            ->join('organizations', 'organizations.id = events.organization_id', 'left')
            ->join('event_importances', 'event_importances.id = events.importance_id', 'left')
            ->orderBy('events.start_date', 'ASC')
            ->findAll();
    }


    public function getEventById($id)
    {
        return $this->select('
                events.id,
                events.title,
                events.description,
                events.location,
                events.start_date,
                events.end_date,
                events.start_time,
                events.end_time,
                categories.category_name AS category,
                users.email AS created_by,
                organizations.organization_name AS organization,
                event_importances.name AS importance
            ')
            ->join('categories', 'categories.id = events.category_id', 'left')
            ->join('users', 'users.id = events.created_by', 'left')
            ->join('organizations', 'organizations.id = events.organization_id', 'left')
            ->join('event_importances', 'event_importances.id = events.importance_id', 'left')
            ->where('events.id', $id)
            ->orderBy('events.start_date', 'ASC')
            ->findAll();
    }

    public function getEventsByCategory($categoryId)
    {
        return $this->where('category_id', $categoryId)->findAll();
    }

    public function getEventsByOrganization($organizationId)
    {
        return $this->select('
                events.id,
                events.title,   
                events.description,
                events.location,
                events.start_date,
                events.end_date,
                events.start_time,
                events.end_time,
                categories.category_name AS category,
                users.email AS created_by,
                organizations.organization_name AS organization,
                event_importances.name AS importance,
                GROUP_CONCAT(CONCAT(audience.target, " (", audience.type, ")") SEPARATOR ", ") AS audiences
            ')
            ->join('categories', 'categories.id = events.category_id', 'left')
            ->join('users', 'users.id = events.created_by', 'left')
            ->join('organizations', 'organizations.id = events.organization_id', 'left')
            ->join('event_importances', 'event_importances.id = events.importance_id', 'left')
            ->join('event_audience', 'event_audience.event_id = events.id', 'left')
            ->join('audience', 'audience.id = event_audience.audience_id', 'left')
            ->where('events.organization_id', $organizationId)
            ->groupBy('events.id')  // prevents duplicates
            ->orderBy('events.start_date', 'ASC')
            ->findAll();
    }

    public function createEvent($data)
    {
        $this->insert($data);
        return $this->insertID();
    }
}