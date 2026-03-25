<?php

namespace App\Models;

use CodeIgniter\Model;

class HeadStatisticsModel extends Model
{
    public function calculateDateRange(string $filter, ?string $customStart = null, ?string $customEnd = null): array
    {
        $endDate = date('Y-m-d 23:59:59');
        $startDate = date('Y-m-d 00:00:00');

        switch ($filter) {
            case 'last7days':
                $startDate = date('Y-m-d 00:00:00', strtotime('-7 days'));
                break;
            case 'last15days':
                $startDate = date('Y-m-d 00:00:00', strtotime('-15 days'));
                break;
            case 'last30days':
                $startDate = date('Y-m-d 00:00:00', strtotime('-30 days'));
                break;
            case 'currentMonth':
                $startDate = date('Y-m-01 00:00:00');
                $endDate = date('Y-m-t 23:59:59');
                break;
            case 'thisYear':
                $startDate = date('Y-01-01 00:00:00');
                $endDate = date('Y-12-31 23:59:59');
                break;
            case 'custom':
                if ($customStart && $customEnd) {
                    $startDate = date('Y-m-d 00:00:00', strtotime($customStart));
                    $endDate = date('Y-m-d 23:59:59', strtotime($customEnd));
                }
                break;
        }

        return [
            'start' => $startDate,
            'end' => $endDate,
            'filter' => $filter
        ];
    }

    public function getTotalTicketsCreated(array $dateRange): array
    {
        $db = \Config\Database::connect();
        $daysDiff = (strtotime($dateRange['end']) - strtotime($dateRange['start'])) / (60 * 60 * 24);

        if ($daysDiff <= 7) {
            $groupFormat = '%Y-%m-%d';
            $labelFormat = 'M d';
        } elseif ($daysDiff <= 31) {
            $groupFormat = '%Y-%m-%d';
            $labelFormat = 'M d';
        } elseif ($daysDiff <= 90) {
            $groupFormat = '%Y-%u';
            $labelFormat = 'Week';
        } else {
            $groupFormat = '%Y-%m';
            $labelFormat = 'M Y';
        }

        $query = $db->query("
            SELECT
                DATE_FORMAT(date_reported, '{$groupFormat}') as period,
                COUNT(*) as count,
                MIN(date_reported) as first_date
            FROM tbl_ticket
            WHERE date_reported BETWEEN ? AND ?
            GROUP BY period
            ORDER BY first_date ASC
        ", [$dateRange['start'], $dateRange['end']]);

        $results = $query->getResultArray();

        $labels = [];
        $values = [];

        foreach ($results as $row) {
            if ($labelFormat === 'Week') {
                $labels[] = 'Week ' . date('W', strtotime($row['first_date']));
            } else {
                $labels[] = date($labelFormat, strtotime($row['first_date']));
            }
            $values[] = (int)$row['count'];
        }

        return [
            'labels' => $labels,
            'values' => $values
        ];
    }

    public function getAverageResolutionTime(array $dateRange): array
    {
        $db = \Config\Database::connect();
        $query = $db->query("
            SELECT
                AVG(TIMESTAMPDIFF(HOUR, t.date_reported, ts.datetime_resolved)) as avg_hours
            FROM tbl_ticket t
            INNER JOIN tblticket_support ts ON ts.ticket_id = t.ticket_id
            WHERE t.date_reported BETWEEN ? AND ?
            AND ts.datetime_resolved IS NOT NULL
        ", [$dateRange['start'], $dateRange['end']]);

        $result = $query->getRowArray();
        $avgHours = $result['avg_hours'] ?? 0;

        return [
            'hours' => round($avgHours, 2)
        ];
    }

    public function getTicketsByCategory(array $dateRange): array
    {
        $db = \Config\Database::connect();
        $query = $db->query("
            SELECT
                c.category_name,
                COUNT(*) as count
            FROM tbl_ticket t
            LEFT JOIN tblcategory c ON c.cat_id = t.cat_id
            WHERE t.date_reported BETWEEN ? AND ?
            GROUP BY t.cat_id, c.category_name
            ORDER BY count DESC
        ", [$dateRange['start'], $dateRange['end']]);

        $results = $query->getResultArray();

        $labels = [];
        $values = [];

        foreach ($results as $row) {
            $labels[] = $row['category_name'] ?? 'Uncategorized';
            $values[] = (int)$row['count'];
        }

        return [
            'labels' => $labels,
            'values' => $values
        ];
    }

    public function getTicketsByDepartment(array $dateRange): array
    {
        $db = \Config\Database::connect();
        $query = $db->query("
            SELECT
                t.division as department,
                COUNT(*) as count
            FROM tbl_ticket t
            WHERE t.date_reported BETWEEN ? AND ?
            AND t.division IS NOT NULL
            AND t.division != ''
            GROUP BY t.division
            ORDER BY count DESC
        ", [$dateRange['start'], $dateRange['end']]);

        $results = $query->getResultArray();

        $labels = [];
        $values = [];

        foreach ($results as $row) {
            $labels[] = $row['department'] ?? 'Unknown';
            $values[] = (int)$row['count'];
        }

        return [
            'labels' => $labels,
            'values' => $values
        ];
    }

    public function getTicketsByTechnician(array $dateRange): array
    {
        $db = \Config\Database::connect();
        $query = $db->query("
            SELECT
                CONCAT(u.lastName, ', ', u.firstName) as technician_name,
                COUNT(*) as count
            FROM tbl_ticket t
            INNER JOIN tbluser u ON u.user_id = t.accepted_by
            WHERE t.date_reported BETWEEN ? AND ?
            AND t.accepted_by IS NOT NULL
            AND u.role IN ('SDT', 'DMT', 'NMT', 'SDTH', 'DMTH', 'NMTH')
            GROUP BY t.accepted_by, technician_name
            ORDER BY count DESC
        ", [$dateRange['start'], $dateRange['end']]);

        $results = $query->getResultArray();

        $labels = [];
        $values = [];

        foreach ($results as $row) {
            $labels[] = $row['technician_name'];
            $values[] = (int)$row['count'];
        }

        return [
            'labels' => $labels,
            'values' => $values
        ];
    }

    public function getDashboardStats(string $filter, ?string $startDate = null, ?string $endDate = null): array
    {
        $dateRange = $this->calculateDateRange($filter, $startDate, $endDate);

        return [
            'total_tickets' => $this->getTotalTicketsCreated($dateRange),
            'avg_resolution_time' => $this->getAverageResolutionTime($dateRange),
            'tickets_by_category' => $this->getTicketsByCategory($dateRange),
            'tickets_by_department' => $this->getTicketsByDepartment($dateRange),
            'tickets_by_technician' => $this->getTicketsByTechnician($dateRange)
        ];
    }
}
