<?php

namespace App\Controllers;

use App\Models\EventsModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\API\ResponseTrait;

class Events extends BaseController
{
    protected $eventsModel;
    use ResponseTrait;

    public function __construct()
    {
        $this->eventsModel = new EventsModel();
    }

    public function index()
    {
        $data['events'] = $this->eventsModel->findEvents();
        //return $this->response->setJSON($data['events']);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Events retrieved successfully',
            'data' => $data['events']
        ], 200);

    }

    public function show($id)
    {
        $data['event'] = $this->eventsModel->findEventById($id);
        if (!$data['event']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Event with ID $id not found");
        }
        //return $this->response->setJSON($data['event']);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Event retrieved successfully',
            'data' => $data['event']
        ], 200);

    }

    public function indexByOrganization()
    {
        $organizationId = $this->request->getGet('organizationId'); 
        if (!$organizationId) {
            //return $this->response->setStatusCode(400)->setJSON(['error' => 'Organization ID is required']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Organization ID is required']
            ], 400);

        }
        $data['events'] = $this->eventsModel->findEventsByOrganizationId($organizationId);
        if (empty($data['events'])) {
            //return $this->response->setStatusCode(404)->setJSON(['error' => "No events found for organization ID $organizationId"]);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => "No events found for organization ID $organizationId"]
            ], 404);

        }
        //return $this->response->setJSON($data['events']);
        return $this ->respond([
            'status' => 'success',
            'messages' => 'Events retrieved successfully',
            'data' => $data['events']
        ], 200);

    }

    public function delete($id = null)
    {
        $organizationId = $this->request->getGet('organizationId'); // GET param
        log_message('debug', 'EventId: ' . $id . ' OrgId: ' . $organizationId);

        if (!$id || !$organizationId) {
            // return $this->response->setStatusCode(400)
            //                     ->setJSON(['error' => 'Event ID and Organization ID are required']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Event ID and Organization ID are required']
            ], 400);
        }

        try {
            $deleted = $this->eventsModel->deleteEventByOrganizationId($id, $organizationId);
        } catch (\Exception $e) {
            log_message('error', 'Delete exception: ' . $e->getMessage());
            // return $this->response->setStatusCode(500)
            //                     ->setJSON(['error' => 'Internal server error']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Internal server error']
            ], 500);

        }

        if ($deleted) {
            //return $this->response->setJSON(['message' => 'Event deleted successfully']);
            return $this ->respond([
                'status' => 'success',
                'messages' => 'Event deleted successfully'
            ], 200);

        } else {
            // return $this->response->setStatusCode(403)
            //                     ->setJSON(['error' => 'Event not found or access denied']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Event not found or access denied']
            ], 403);

        }
    }

    public function store()
    {
        $payload = $this->request->getJSON(true) ?: $this->request->getPost();

        if (!$payload) {
            // return $this->response->setStatusCode(400)
            //     ->setJSON(['status' => 'error', 'message' => 'Invalid or empty request body.']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Invalid or empty request body.']
            ], 400);

        }

        $organizationId = $payload['organization_id'] ?? null;
        $userId         = $payload['created_by'] ?? null;

        if (!$organizationId || !$userId) {
            // return $this->response->setStatusCode(400)
            //     ->setJSON(['status' => 'error', 'message' => 'User ID and Organization ID are required']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'User ID and Organization ID are required']
            ], 400);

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
            $eventId = $this->eventsModel->insertEventWithAudiences($eventData, $audienceIds);

            if ($eventId) {
                // return $this->response->setJSON([
                //     'status'   => 'success',
                //     'message'  => 'Event created successfully',
                //     'event_id' => $eventId,
                // ]);
                return $this ->respond([
                    'status' => 'success',
                    'messages' => 'Event created successfully',
                    'event_id' => $eventId
                ], 201);

            }

            // return $this->response->setStatusCode(500)
            //     ->setJSON(['status' => 'error', 'message' => 'Failed to create event']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Failed to create event']
            ], 500);

        } catch (\Throwable $e) {
            log_message('error', 'Create Event failed: {msg}', ['msg' => $e->getMessage()]);
            // return $this->response->setStatusCode(500)
            //     ->setJSON(['status' => 'error', 'message' => 'Unexpected server error']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Unexpected server error']
            ], 500);

        }
    }
    public function update($eventId = null)
    {
        $payload = $this->request->getJSON(true) ?: $this->request->getPost();

        if (!$eventId || !$payload) {
            // return $this->response->setStatusCode(400)
            //     ->setJSON(['status' => 'error', 'message' => 'Event ID and payload are required']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Event ID and payload are required']
            ], 400);

        }

        $organizationId = $payload['organization_id'] ?? null;
        $userId         = $payload['created_by'] ?? null;

        if (!$organizationId || !$userId) {
            // return $this->response->setStatusCode(400)
            //     ->setJSON(['status' => 'error', 'message' => 'User ID and Organization ID are required']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'User ID and Organization ID are required']
            ], 400);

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
            $updated = $this->eventsModel->updateEventWithAudiences($eventId, $eventData, $audienceIds);

            if ($updated) {
                // return $this->response->setJSON([
                //     'status'   => 'success',
                //     'message'  => 'Event updated successfully',
                //     'event_id' => $eventId,
                // ]);
                return $this ->respond([
                    'status' => 'success',
                    'messages' => 'Event updated successfully',
                    'event_id' => $eventId
                ], 200);

            }

            // return $this->response->setStatusCode(500)
            //     ->setJSON(['status' => 'error', 'message' => 'Failed to update event']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Failed to update event']
            ], 500);

        } catch (\Throwable $e) {
            log_message('error', 'Update Event failed: {msg}', ['msg' => $e->getMessage()]);
            // return $this->response->setStatusCode(500)
            //     ->setJSON(['status' => 'error', 'message' => 'Unexpected server error']);
            return $this ->respond([
                'status' => 'error',
                'messages' => ['error' => 'Unexpected server error']
            ], 500);
        }
    }


}