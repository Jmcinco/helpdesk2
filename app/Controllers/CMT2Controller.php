<?php

namespace App\Controllers;

use App\Models\UserModel;

class CMT2Controller extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        if (!session()->get('user_id')) {
            header('Location: ' . base_url('auth/login'));
            exit();
        }

        $userRole = session()->get('role');
        $this->userModel = new UserModel();

        if ($userRole !== 'CMT2') {
            $redirectUrl = $this->userModel->getRedirectUrl($userRole);
            header('Location: ' . base_url($redirectUrl));
            exit();
        }
    }

    private function setUserSessionDetails(): void
    {
        $user = $this->userModel->getUserWithDivision(session()->get('user_id'));

        if ($user) {
            $fullName = trim($user['lastName'] . ', ' . $user['firstName'] . ' ' . ($user['middleInitial'] ?? ''));
            $roleDisplayName = $this->userModel->getRoleDisplayName($user['role']);

            session()->set([
                'name'            => $fullName,
                'firstName'       => $user['firstName'],
                'lastName'        => $user['lastName'],
                'middleInitial'   => $user['middleInitial'] ?? '',
                'div_id'          => $user['div_id'] ?? '',
                'divisionName'    => $user['divisionName'] ?? 'N/A',
                'roleDisplayName' => $roleDisplayName,
            ]);
        }
    }

    public function index()
    {
        $this->setUserSessionDetails();
        return view('CMT2/escalatedTickets');
    }

    public function escalatedTickets()
    {
        $this->setUserSessionDetails();
        return view('CMT2/EscalatedTicketDashboard');
    }

public function getEscalatedTickets()
{
    try {
        $ticketModel = new \App\Models\TicketModel();
        return $this->response->setJSON([
            'success' => true,
            'tickets' => $ticketModel->getEscalatedTicketsForCMT2(),
        ]);
    } catch (\Exception $e) {
        log_message('error', 'CMT2Controller::getEscalatedTickets error: ' . $e->getMessage());
        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to load escalated tickets',
        ]);
    }
}

    public function getTicketDetails($ticketId)
    {
        $ticketModel = new \App\Models\TicketModel();
        $ticketSupportModel = new \App\Models\TicketSupportModel();

        $ticket = $ticketModel->getTicketWithDetails($ticketId);

        if (!$ticket) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ticket not found',
            ]);
        }

        $resolution = $ticketSupportModel->where('ticket_id', $ticketId)->first();

        return $this->response->setJSON([
            'success'    => true,
            'ticket'     => $ticket,
            'resolution' => $resolution,
        ]);
    }

    public function saveTicketSupport()
    {
        $ticketSupportModel = new \App\Models\TicketSupportModel();
        $ticketModel        = new \App\Models\TicketModel();

        $ticketId    = $this->request->getPost('ticket_id');
        $actionTaken = $this->request->getPost('action_taken');
        $status      = $this->request->getPost('status');
        $userId      = session()->get('user_id');

        $ticket = $ticketModel->find($ticketId);
        if (!$ticket) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ticket not found',
            ]);
        }

        $datetimeResolved = null;
        if (in_array($status, ['RESOLVED', 'CLOSED'])) {
            $datetimeResolved = date('Y-m-d H:i:s');
        }

        $existingSupport = $ticketSupportModel->where('ticket_id', $ticketId)->first();

        if ($existingSupport) {
            $saved = $ticketSupportModel->update($existingSupport['support_id'], [
                'staff_id'          => $userId,
                'action_taken'      => $actionTaken,
                'source_of_request' => 'System',
                'datetime_resolved' => $datetimeResolved,
                'status'            => $status ?: 'ESCALATED',
                'accepted_by'       => $userId,
            ]);
        } else {
            $saved = $ticketSupportModel->insert([
                'ticket_id'         => $ticketId,
                'staff_id'          => $userId,
                'action_taken'      => $actionTaken,
                'source_of_request' => 'System',
                'accepted_by'       => $ticket['accepted_by'],
                'response_time'     => 'N/A',
                'datetime_resolved' => $datetimeResolved,
                'status'            => $status ?: 'ESCALATED',
            ]);
        }

        if ($saved) {
            $newStatus = $status ?: 'ESCALATED';

            $updateData = ['status' => $newStatus];
            if (in_array($newStatus, ['RESOLVED', 'CLOSED'])) {
                $updateData['resolved_by'] = $userId;
            }

            // If CMT2 escalates further, update accepted_by to CMT2 so Head sees it
            if ($newStatus === 'ESCALATED') {
                $updateData['accepted_by'] = $userId;
            }

            $ticketModel->update($ticketId, $updateData);

            // Send email notification if ticket is closed
            if ($newStatus === 'CLOSED') {
                $this->sendClosedTicketEmail($ticketId, $ticket);
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Ticket resolution saved successfully',
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to save ticket resolution',
        ]);
    }

    public function updateProblemDescription()
    {
        $ticketModel = new \App\Models\TicketModel();

        $json              = $this->request->getJSON();
        $ticketId          = $json->ticket_id ?? null;
        $problemDescription = $json->problem_description ?? null;

        if (!$ticketId || !$problemDescription) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Ticket ID and problem description are required',
            ]);
        }

        if ($ticketModel->update($ticketId, ['problem_description' => $problemDescription])) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Problem description updated successfully',
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Failed to update problem description',
        ]);
    }

    public function printTSRForm($ticketId)
    {
        $ticketModel        = new \App\Models\TicketModel();
        $ticketSupportModel = new \App\Models\TicketSupportModel();

        $ticket     = $ticketModel->getTicketWithDetails($ticketId);
        $resolution = $ticketSupportModel->where('ticket_id', $ticketId)->first();

        if (!$ticket) {
            return redirect()->back()->with('error', 'Ticket not found');
        }

        $ticketYear         = date('Y', strtotime($ticket['date_reported']));
        $ticketIdFormatted  = 'TSR-' . $ticketYear . '-' . str_pad($ticket['ticket_id'], 6, '0', STR_PAD_LEFT);

        return view('Technical/TSRFormPrint', [
            'ticket'            => $ticket,
            'resolution'        => $resolution,
            'ticketIdFormatted' => $ticketIdFormatted,
            'dateReported'      => $ticket['date_reported'] ? date('F d, Y h:i A', strtotime($ticket['date_reported'])) : 'N/A',
            'dateResolved'      => $resolution['datetime_resolved'] ? date('F d, Y h:i A', strtotime($resolution['datetime_resolved'])) : 'N/A',
            'acceptedByName'    => $ticket['accepted_by_name'] ?? 'N/A',
            'categoryShade'     => [],
            'sourceShade'       => [],
        ]);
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