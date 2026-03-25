<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketSupportModel extends Model
{
    protected $table      = 'tblticket_support';
    protected $primaryKey = 'support_id';
    protected $allowedFields = [
        'ticket_id',
        'staff_id',
        'action_taken',
        'source_of_request',
        'accepted_by',
        'response_time',
        'status',
        'datetime_resolved'
    ];

    public function getResolutionByTicketId(int $ticketId): ?array
    {
        return $this->where('ticket_id', $ticketId)->first();
    }

    public function saveTicketSupport(int $ticketId, array $ticket, int $userId, string $actionTaken, string $sourceOfRequest, ?string $status = null): array
    {
        if (!$ticket['date_accepted']) {
            return [
                'success' => false,
                'message' => 'Ticket has not been accepted yet'
            ];
        }

        $datetimeResolved = null;
        if ($status === 'RESOLVED' || $status === 'CLOSED') {
            $datetimeResolved = date('Y-m-d H:i:s');
        }

        $existingSupport = $this->where('ticket_id', $ticketId)->first();

        if ($existingSupport) {
            $updateData = [
                'staff_id' => $userId,
                'action_taken' => $actionTaken,
                'source_of_request' => $sourceOfRequest ?: 'System',
                'datetime_resolved' => $datetimeResolved,
                'status' => $status ?: 'RESOLVED'
            ];
            $saved = $this->update($existingSupport['support_id'], $updateData);
        } else {
            $ticketModel = new TicketModel();
            $responseTimeFormatted = '0 seconds';
            if ($ticket['date_accepted'] && $ticket['date_reported']) {
                $responseTimeFormatted = $ticketModel->calculateResponseTime(
                    $ticket['date_reported'],
                    $ticket['date_accepted']
                );
            }

            $supportData = [
                'ticket_id' => $ticketId,
                'staff_id' => $userId,
                'action_taken' => $actionTaken,
                'source_of_request' => $sourceOfRequest ?: 'System',
                'accepted_by' => $ticket['accepted_by'],
                'response_time' => $responseTimeFormatted,
                'datetime_resolved' => $datetimeResolved,
                'status' => $status ?: 'RESOLVED'
            ];
            $saved = $this->insert($supportData);
        }

        if ($saved) {
            return [
                'success' => true,
                'message' => 'Ticket resolution saved successfully',
                'new_status' => $status ?: 'RESOLVED'
            ];
        }

        return [
            'success' => false,
            'message' => 'Failed to save ticket resolution'
        ];
    }
}
