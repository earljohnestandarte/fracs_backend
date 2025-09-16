<?php

namespace App\Models;
use CodeIgniter\Model;

class EventsModel extends Model
{
    protected $table = 'events';

    protected $allowedFields = [
        'title', 'description', 'location', 'start_date', 'end_date',
        'start_time', 'end_time', 'category_id', 'created_by',
        'organization_id', 'importance_id'
    ];

    public function findEvents()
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


    public function findEventById($id)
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

    public function deleteEventByOrganizationId($eventId, $organizationId)
    {
        $event = $this->where('id', $eventId)
                    ->where('organization_id', $organizationId)
                    ->first();

        if (!$event) {
            log_message('debug', "Event not found: $eventId Org: $organizationId");
            return false; 
        }

        try {
            // Delete related attendances first
            $this->db->table('attendances')->where('event_id', $eventId)->delete();
            $this->db->table('event_excuses')->where('event_id', $eventId)->delete();

            // Then delete the event
            $result = $this->delete($eventId);
            log_message('debug', "Delete result: " . var_export($result, true));
            return $result;
        } catch (\Throwable $e) {
            log_message('error', 'DeleteByOrg exception: ' . $e->getMessage());
            throw $e;
        }
    }


    public function findEventsByOrganizationId($organizationId)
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
                events.organization_id,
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

    public function insertEventWithAudiences(array $eventData, array $audienceIds = []): ?int
    {
        try {
            $this->db->transStart(); 

            $this->insert($eventData);
            $eventId = (int) $this->getInsertID();

            if ($eventId && !empty($audienceIds)) {
                $rows = array_map(fn($audId) => [
                    'event_id' => $eventId,
                    'audience_id' => (int)$audId,
                ], $audienceIds);

                $this->db->table('event_audience')->insertBatch($rows);
            }

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return null;
            }

            return $eventId ?: null;
        } catch (\Throwable $e) {
            log_message('error', 'Model createEventWithAudiences failed: {msg}', ['msg' => $e->getMessage()]);
            throw $e; // rethrow to be caught by controller
        }
    }

    public function updateEventWithAudiences(int $eventId, array $eventData, array $audienceIds = []): bool
    {
        try {
            $this->db->transStart();

            $this->update($eventId, $eventData);

            $this->db->table('event_audience')
                ->where('event_id', $eventId)
                ->delete();

            if (!empty($audienceIds)) {
                $rows = array_map(fn($audId) => [
                    'event_id'    => $eventId,
                    'audience_id' => (int) $audId,
                ], $audienceIds);

                $this->db->table('event_audience')->insertBatch($rows);
            }

            $this->db->transComplete();

            return $this->db->transStatus(); // true if success, false if failed
        } catch (\Throwable $e) {
            log_message('error', 'Model updateEvent failed: {msg}', ['msg' => $e->getMessage()]);
            throw $e;
        }
    }


}