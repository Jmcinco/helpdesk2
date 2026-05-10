<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketModel extends Model
{
    protected $table      = 'tbl_ticket';
    protected $primaryKey = 'ticket_id';

    protected $allowedFields = [
        'user_id',
        'end_user',
        'requestor_name',
        'position',
        'division',
        'cat_id',
        'asset_id',
        'property_number',
        'category_details',
        'problem_description',
        'status',
        'accepted_by',
        'date_accepted',
        'resolved_by'
    ];

    protected $returnType = 'array';

    public function getTicketsByUser(int $userId): array
    {
        return $this->select('tbl_ticket.*, tblcategory.category_name')
                    ->join('tblcategory', 'tblcategory.cat_id = tbl_ticket.cat_id', 'left')
                    ->where('tbl_ticket.user_id', $userId)
                    ->orderBy('tbl_ticket.date_reported', 'DESC')
                    ->findAll();
    }

    public function getTicketWithDetails(int $ticketId): ?array
    {
        return $this->select('tbl_ticket.*, tblcategory.category_name, tbluser.firstName, tbluser.lastName,
                              acceptedBy.firstName as accepted_firstName, acceptedBy.lastName as accepted_lastName,
                              acceptedBy.role as accepted_role,
                              CONCAT(acceptedBy.lastName, ", ", acceptedBy.firstName) as accepted_by_name,
                              tblict_assets.serial_number as asset_serial_number,
                              CONCAT(resolvedBy.lastName, ", ", resolvedBy.firstName) as resolved_by_name')
                    ->join('tblcategory', 'tblcategory.cat_id = tbl_ticket.cat_id', 'left')
                    ->join('tbluser', 'tbluser.user_id = tbl_ticket.user_id', 'left')
                    ->join('tbluser as acceptedBy', 'acceptedBy.user_id = tbl_ticket.accepted_by', 'left')
                    ->join('tbluser as resolvedBy', 'resolvedBy.user_id = tbl_ticket.resolved_by', 'left')
                    ->join('tblict_assets', 'tblict_assets.asset_id = tbl_ticket.asset_id', 'left')
                    ->where('tbl_ticket.ticket_id', $ticketId)
                    ->first();
    }

    /**
     * Count tickets for a user filtered by status
     * (moved from EmployeeController::employeeDashboard inline countAllResults calls)
     */
    public function countByUserAndStatus(int $userId, string $status): int
    {
        return $this->where('user_id', $userId)
                    ->where('status', $status)
                    ->countAllResults();
    }

    /**
     * Get closed tickets for a user, with resolution date and acceptor name
     * (moved from EmployeeController::getClosedTickets)
     */
    public function getClosedTicketsByUser(int $userId): array
    {
        return $this->select('tbl_ticket.*, tblcategory.category_name,
                              tblticket_support.datetime_resolved,
                              acceptedBy.firstName as accepted_firstName,
                              acceptedBy.lastName as accepted_lastName')
                    ->join('tblcategory', 'tblcategory.cat_id = tbl_ticket.cat_id', 'left')
                    ->join('tblticket_support', 'tblticket_support.ticket_id = tbl_ticket.ticket_id', 'left')
                    ->join('tbluser as acceptedBy', 'acceptedBy.user_id = tbl_ticket.accepted_by', 'left')
                    ->where('tbl_ticket.user_id', $userId)
                    ->where('tbl_ticket.status', 'CLOSED')
                    ->orderBy('tblticket_support.datetime_resolved', 'DESC')
                    ->findAll();
    }

    public function getTicketsByAcceptedBy(int $acceptedBy): array
    {
        return $this->select('tbl_ticket.*, tblcategory.category_name, tbluser.div_id, tbldivision.div_code, tbldivision.division as division_name')
                    ->join('tblcategory', 'tblcategory.cat_id = tbl_ticket.cat_id', 'left')
                    ->join('tbluser', 'tbluser.user_id = tbl_ticket.user_id', 'left')
                    ->join('tbldivision', 'tbldivision.div_id = tbluser.div_id', 'left')
                    ->where('tbl_ticket.accepted_by', $acceptedBy)
                    ->orderBy('tbl_ticket.date_accepted', 'DESC')
                    ->findAll();
    }

    public function getEscalatedTickets(): array
    {
        return $this->select('tbl_ticket.*, tblcategory.category_name, tbluser.div_id, tbldivision.div_code,
                              tbldivision.division as division_name,
                              acceptedBy.firstName as accepted_firstName,
                              acceptedBy.lastName as accepted_lastName,
                              acceptedBy.role as accepted_role')
                    ->join('tblcategory', 'tblcategory.cat_id = tbl_ticket.cat_id', 'left')
                    ->join('tbluser', 'tbluser.user_id = tbl_ticket.user_id', 'left')
                    ->join('tbldivision', 'tbldivision.div_id = tbluser.div_id', 'left')
                    ->join('tbluser as acceptedBy', 'acceptedBy.user_id = tbl_ticket.accepted_by', 'left')
                    ->where('tbl_ticket.status', 'ESCALATED')
                    ->orderBy('tbl_ticket.date_accepted', 'DESC')
                    ->findAll();
    }

    public function getEscalatedTicketsForCMT2(): array
    {
        return $this->select('tbl_ticket.*, tblcategory.category_name, tbluser.div_id, tbldivision.div_code,
                              tbldivision.division as division_name,
                              acceptedBy.firstName as accepted_firstName,
                              acceptedBy.lastName as accepted_lastName,
                              acceptedBy.role as accepted_role')
                    ->join('tblcategory', 'tblcategory.cat_id = tbl_ticket.cat_id', 'left')
                    ->join('tbluser', 'tbluser.user_id = tbl_ticket.user_id', 'left')
                    ->join('tbldivision', 'tbldivision.div_id = tbluser.div_id', 'left')
                    ->join('tbluser as acceptedBy', 'acceptedBy.user_id = tbl_ticket.accepted_by', 'left')
                    ->where('tbl_ticket.status', 'ESCALATED')
                    ->whereIn('acceptedBy.role', ['SDT', 'DMT', 'NMT', 'SDTH', 'DMTH', 'NMTH'])
                    ->orderBy('tbl_ticket.date_accepted', 'DESC')
                    ->findAll();
    }

    public function getEscalatedTicketsForHead(): array
    {
        return $this->select('tbl_ticket.*, tblcategory.category_name, tbluser.div_id, tbldivision.div_code,
                              tbldivision.division as division_name,
                              acceptedBy.firstName as accepted_firstName,
                              acceptedBy.lastName as accepted_lastName,
                              acceptedBy.role as accepted_role')
                    ->join('tblcategory', 'tblcategory.cat_id = tbl_ticket.cat_id', 'left')
                    ->join('tbluser', 'tbluser.user_id = tbl_ticket.user_id', 'left')
                    ->join('tbldivision', 'tbldivision.div_id = tbluser.div_id', 'left')
                    ->join('tbluser as acceptedBy', 'acceptedBy.user_id = tbl_ticket.accepted_by', 'left')
                    ->where('tbl_ticket.status', 'ESCALATED')
                    ->orderBy('tbl_ticket.date_accepted', 'DESC')
                    ->findAll();
    }

    public function getEscalatedTicketsForTechnical(): array
    {
        return $this->select('tbl_ticket.*, tblcategory.category_name, tbluser.div_id, tbldivision.div_code,
                              tbldivision.division as division_name,
                              acceptedBy.firstName as accepted_firstName,
                              acceptedBy.lastName as accepted_lastName,
                              acceptedBy.role as accepted_role')
                    ->join('tblcategory', 'tblcategory.cat_id = tbl_ticket.cat_id', 'left')
                    ->join('tbluser', 'tbluser.user_id = tbl_ticket.user_id', 'left')
                    ->join('tbldivision', 'tbldivision.div_id = tbluser.div_id', 'left')
                    ->join('tbluser as acceptedBy', 'acceptedBy.user_id = tbl_ticket.accepted_by', 'left')
                    ->where('tbl_ticket.status', 'ESCALATED')
                    ->whereIn('acceptedBy.role', ['SDT', 'DMT', 'NMT', 'SDTH', 'DMTH', 'NMTH'])
                    ->orderBy('tbl_ticket.date_accepted', 'DESC')
                    ->findAll();
    }

    public function getAllTicketsWithAcceptor(): array
    {
        return $this->select('tbl_ticket.*, tblcategory.category_name,
                             acceptedBy.firstName as accepted_firstName,
                             acceptedBy.lastName as accepted_lastName')
                    ->join('tblcategory', 'tblcategory.cat_id = tbl_ticket.cat_id', 'left')
                    ->join('tbluser as acceptedBy', 'acceptedBy.user_id = tbl_ticket.accepted_by', 'left')
                    ->orderBy('tbl_ticket.date_reported', 'DESC')
                    ->findAll();
    }

    public function getTeamTickets(int $excludeUserId, array $technicalRoles, int $limit = 10): array
    {
        return $this->select('tbl_ticket.*, tblcategory.category_name,
                             acceptedBy.firstName as accepted_firstName,
                             acceptedBy.lastName as accepted_lastName,
                             acceptedBy.role as accepted_role')
                    ->join('tblcategory', 'tblcategory.cat_id = tbl_ticket.cat_id', 'left')
                    ->join('tbluser as acceptedBy', 'acceptedBy.user_id = tbl_ticket.accepted_by', 'left')
                    ->where('tbl_ticket.accepted_by IS NOT NULL')
                    ->where('tbl_ticket.accepted_by !=', $excludeUserId)
                    ->whereIn('acceptedBy.role', $technicalRoles)
                    ->orderBy('tbl_ticket.date_accepted', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    public function getTicketStatistics(): array
    {
        $db = \Config\Database::connect();

        $openTickets = $db->table('tbl_ticket')
                          ->where('accepted_by IS NULL', null, false)
                          ->orWhere('accepted_by', 0)
                          ->countAllResults();

        $ongoingTickets = $db->table('tbl_ticket')
                             ->where('status', 'ON-GOING')
                             ->countAllResults();

        $escalatedTickets = $db->table('tbl_ticket')
                               ->where('status', 'ESCALATED')
                               ->countAllResults();

        $closedTickets = $db->table('tbl_ticket')
                            ->where('status', 'CLOSED')
                            ->countAllResults();

        return [
            'open'      => $openTickets,
            'ongoing'   => $ongoingTickets,
            'escalated' => $escalatedTickets,
            'closed'    => $closedTickets
        ];
    }

    public function calculateResponseTime(string $dateReported, string $dateAccepted): string
    {
        $dateReportedObj = new \DateTime($dateReported);
        $dateAcceptedObj = new \DateTime($dateAccepted);
        $interval = $dateReportedObj->diff($dateAcceptedObj);

        $parts = [];

        if ($interval->d > 0) $parts[] = $interval->d . ' day' . ($interval->d > 1 ? 's' : '');
        if ($interval->h > 0) $parts[] = $interval->h . ' hour' . ($interval->h > 1 ? 's' : '');
        if ($interval->i > 0) $parts[] = $interval->i . ' minute' . ($interval->i > 1 ? 's' : '');
        if (empty($parts) && $interval->s > 0) $parts[] = $interval->s . ' second' . ($interval->s > 1 ? 's' : '');

        return !empty($parts) ? implode(', ', $parts) : '0 seconds';
    }

    public function acceptTicket(int $ticketId, int $userId): array
    {
        $ticket = $this->find($ticketId);
        if (!$ticket) {
            return ['success' => false, 'message' => 'Ticket not found'];
        }

        if ($ticket['accepted_by']) {
            return ['success' => false, 'message' => 'Ticket has already been accepted by another team member'];
        }

        $timezone = new \DateTimeZone('Asia/Manila');
        $currentDateTime = new \DateTime('now', $timezone);

        $responseTimeFormatted = '0 seconds';
        if ($ticket['date_reported']) {
            $responseTimeFormatted = $this->calculateResponseTime(
                $ticket['date_reported'],
                $currentDateTime->format('Y-m-d H:i:s')
            );
        }

        $updateData = [
            'accepted_by'   => $userId,
            'date_accepted' => $currentDateTime->format('Y-m-d H:i:s'),
            'status'        => 'ON-GOING'
        ];

        if ($this->update($ticketId, $updateData)) {
            return [
                'success'       => true,
                'message'       => 'Ticket accepted successfully',
                'ticket'        => $ticket,
                'response_time' => $responseTimeFormatted,
                'date_accepted' => $currentDateTime->format('Y-m-d H:i:s')
            ];
        }

        return ['success' => false, 'message' => 'Failed to accept ticket'];
    }

    public function updateProblemDescription(int $ticketId, string $problemDescription): bool
    {
        return $this->update($ticketId, [
            'problem_description' => $problemDescription
        ]);
    }
}