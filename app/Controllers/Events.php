<?php

namespace App\Controllers;

use App\Models\EventsModel;
use CodeIgniter\HTTP\ResponseInterface;

class Events extends BaseController
{
    protected $eventsModel;

    public function __construct()
    {
        $this->eventsModel = new EventsModel();
    }

    public function index()
    {
        $data['events'] = $this->eventsModel->getEvents();
        return $this->response->setJSON($data['events']);
    }

    public function show($id)
    {
        $data['event'] = $this->eventsModel->getEventById($id);
        if (!$data['event']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Event with ID $id not found");
        }
        return $this->response->setJSON($data['event']);
    }

    public function getEventsByOrganization($organizationId)
    {
        $data['events'] = $this->eventsModel->getEventsByOrganization($organizationId);
        if (empty($data['events'])) {
            return $this->response->setStatusCode(404)->setJSON(['error' => "No events found for organization ID $organizationId"]);
        }
        return $this->response->setJSON($data['events']);
    }

    public function delete($id = null)
    {
        $organizationId = $this->request->getGet('organizationId'); // GET param
        log_message('debug', 'EventId: ' . $id . ' OrgId: ' . $organizationId);

        if (!$id || !$organizationId) {
            return $this->response->setStatusCode(400)
                                ->setJSON(['error' => 'Event ID and Organization ID are required']);
        }

        try {
            $deleted = $this->eventsModel->deleteByOrg($id, $organizationId);
        } catch (\Exception $e) {
            log_message('error', 'Delete exception: ' . $e->getMessage());
            return $this->response->setStatusCode(500)
                                ->setJSON(['error' => 'Internal server error']);
        }

        if ($deleted) {
            return $this->response->setJSON(['message' => 'Event deleted successfully']);
        } else {
            return $this->response->setStatusCode(403)
                                ->setJSON(['error' => 'Event not found or access denied']);
        }
    }

    public function createEvent()
    {
        $payload = $this->request->getJSON(true) ?: $this->request->getPost();

        if (!$payload) {
            return $this->response->setStatusCode(400)
                ->setJSON(['status' => 'error', 'message' => 'Invalid or empty request body.']);
        }

        $organizationId = $payload['organization_id'] ?? null;
        $userId         = $payload['created_by'] ?? null;

        if (!$organizationId || !$userId) {
            return $this->response->setStatusCode(400)
                ->setJSON(['status' => 'error', 'message' => 'User ID and Organization ID are required']);
        }

        $eventData = [
            'title'           => trim($payload['title']),
            'description'     => $payload['description'] ?? null,
            'location'        => $payload['location'] ?? null,
            'start_date'      => $payload['start_date'],
            'end_date'        => $payload['end_date'],
            'start_time'      => $payload['start_time'],
            'end_time'        => $payload['end_time'],
            'category_id'     => (int) $payload['category_id'],
            'created_by'      => (int) $userId,
            'organization_id' => (int) $organizationId,
            'importance_id'   => (int) $payload['importance_id'],
        ];

        $audienceIds = !empty($payload['audience']) ? array_map('intval', $payload['audience']) : [];

        // Debug logging
        log_message('debug', 'Received event data: {data}', ['data' => json_encode($eventData)]);
        log_message('debug', 'Received audience IDs: {aud}', ['aud' => json_encode($audienceIds)]);

        try {
            $eventId = $this->eventsModel->createEventWithAudiences($eventData, $audienceIds);

            if ($eventId) {
                return $this->response->setJSON([
                    'status'   => 'success',
                    'message'  => 'Event created successfully',
                    'event_id' => $eventId,
                ]);
            }

            return $this->response->setStatusCode(500)
                ->setJSON(['status' => 'error', 'message' => 'Failed to create event']);
        } catch (\Throwable $e) {
            log_message('error', 'Create Event failed: {msg}', ['msg' => $e->getMessage()]);
            return $this->response->setStatusCode(500)
                ->setJSON(['status' => 'error', 'message' => 'Unexpected server error']);
        }
    }
    public function update($eventId = null)
    {
        $payload = $this->request->getJSON(true) ?: $this->request->getPost();

        if (!$eventId || !$payload) {
            return $this->response->setStatusCode(400)
                ->setJSON(['status' => 'error', 'message' => 'Event ID and payload are required']);
        }

        $organizationId = $payload['organization_id'] ?? null;
        $userId         = $payload['created_by'] ?? null;

        if (!$organizationId || !$userId) {
            return $this->response->setStatusCode(400)
                ->setJSON(['status' => 'error', 'message' => 'User ID and Organization ID are required']);
        }

        $eventData = [
            'title'           => trim($payload['title']),
            'description'     => $payload['description'] ?? null,
            'location'        => $payload['location'] ?? null,
            'start_date'      => $payload['start_date'],
            'end_date'        => $payload['end_date'],
            'start_time'      => $payload['start_time'],
            'end_time'        => $payload['end_time'],
            'category_id'     => (int) $payload['category_id'],
            'organization_id' => (int) $organizationId,
            'importance_id'   => (int) $payload['importance_id'],
            'updated_by'      => (int) $userId,  // <-- good practice
            'updated_at'      => date('Y-m-d H:i:s')
        ];

        $audienceIds = !empty($payload['audience']) ? array_map('intval', $payload['audience']) : [];

        try {
            $updated = $this->eventsModel->updateEvent($eventId, $eventData, $audienceIds);

            if ($updated) {
                return $this->response->setJSON([
                    'status'   => 'success',
                    'message'  => 'Event updated successfully',
                    'event_id' => $eventId,
                ]);
            }

            return $this->response->setStatusCode(500)
                ->setJSON(['status' => 'error', 'message' => 'Failed to update event']);
        } catch (\Throwable $e) {
            log_message('error', 'Update Event failed: {msg}', ['msg' => $e->getMessage()]);
            return $this->response->setStatusCode(500)
                ->setJSON(['status' => 'error', 'message' => 'Unexpected server error']);
        }
    }


}