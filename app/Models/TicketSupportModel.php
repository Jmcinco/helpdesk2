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
            $newStatus = $status ?: 'RESOLVED';

            // Send email notification if ticket is closed
            if ($newStatus === 'CLOSED') {
                $this->sendClosedTicketEmail($ticketId, $ticket);
            }

            return [
                'success' => true,
                'message' => 'Ticket resolution saved successfully',
                'new_status' => $newStatus
            ];
        }

        return [
            'success' => false,
            'message' => 'Failed to save ticket resolution'
        ];
    }

    /**
     * Send email notification to employee when ticket is closed
     */
    private function sendClosedTicketEmail(int $ticketId, array $ticket): void
    {
        try {
            $userModel = new \App\Models\UserModel();
            $employee = $userModel->find($ticket['user_id']);

            if (!$employee || empty($employee['emailAddress'])) {
                log_message('warning', "Cannot send email for ticket {$ticketId}: Employee email not found");
                return;
            }

            $ticketYear = date('Y', strtotime($ticket['date_reported']));
            $ticketIdFormatted = 'TSR-' . $ticketYear . '-' . str_pad($ticketId, 6, '0', STR_PAD_LEFT);

            $employeeName = $employee['firstName'] . ' ' . $employee['lastName'];
            $feedbackUrl = base_url('employee/clientFeedback');

            $email = \Config\Services::email();

            $email->setFrom('helpdesk@pia.gov.ph', 'PIA Helpdesk System');
            $email->setTo($employee['emailAddress']);
            $email->setSubject('Ticket Closed - Please Complete Feedback Form');

            $message = "Dear {$employeeName},\n\n";
            $message .= "Your ticket {$ticketIdFormatted} has been closed.\n\n";
            $message .= "We would appreciate your feedback on the service you received.\n";
            $message .= "Please take a moment to complete the Client Feedback Form by visiting:\n\n";
            $message .= "{$feedbackUrl}\n\n";
            $message .= "Thank you for using the PIA Helpdesk System.\n\n";
            $message .= "Best regards,\n";
            $message .= "PIA ICT Support Team";

            $email->setMessage($message);

            if ($email->send()) {
                log_message('info', "Feedback email sent successfully for ticket {$ticketId} to {$employee['emailAddress']}");
            } else {
                log_message('error', "Failed to send feedback email for ticket {$ticketId}: " . $email->printDebugger(['headers']));
            }
        } catch (\Exception $e) {
            log_message('error', "Error sending feedback email for ticket {$ticketId}: " . $e->getMessage());
        }
    }
}
