<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'tbluser';
    protected $primaryKey = 'user_id';

    protected $allowedFields = [
        'lastName',
        'firstName',
        'middleInitial',
        'role',
        'emailAddress',
        'password',
        'pos_id',
        'div_id',
    ];

    private array $roleGroups = [
        'DMT'      => ['DMT', 'DMTH', 'DC'],
        'SDT'      => ['SDT', 'SDTH', 'DC'],
        'NMT'      => ['NMT', 'NMTH', 'DC'],
        'CMT'      => ['CMT2'],
        'Employee' => ['E'],
        'Admin'    => ['A'],
    ];

    private function isRoleInGroup(string $role, string $group): bool
    {
        return in_array($role, $this->roleGroups[$group] ?? [], true);
    }

    public function getUsersByRoleCategory(string $category): array
    {
        if (! isset($this->roleGroups[$category])) {
            return [];
        }

        return $this->whereIn('role', $this->roleGroups[$category])->findAll();
    }

public function getRedirectUrl(string $role): string
{
    // Technical Team
    if (in_array($role, ['SDT', 'DMT', 'NMT'], true)) {
        return '/TechnicalTeamDashboard';
    }
    // Technical Head
    if (in_array($role, ['SDTH', 'DMTH', 'NMTH'], true)) {
        return '/HeadDashboard';
    }
    if (in_array($role, ['CMT2'], true)) {
        return '/CMT2/EscalatedTicketDashboard';
    }
    // Employee + Division Chief
    if (in_array($role, ['E', 'DC'], true)) {
        return '/EmployeeDashboard';
    }
    // Admin
    if (in_array($role, ['A'], true)) {
        return '/AuditTrail';
    }

    // Fallback — log unhandled role
    log_message('error', 'Unhandled role in getRedirectUrl: ' . $role);
    return '/auth/login';
}

    public function redirectUserByRole(array $user)
    {
        return redirect()->to($this->getRedirectUrl($user['role'] ?? ''));
    }

    public function getUserWithDivision(int $userId): ?array
    {
        $result = $this->select('tbluser.*, tbldivision.division as divisionName, tblposition.position as positionName')
            ->join('tbldivision', 'tbldivision.div_id = tbluser.div_id', 'left')
            ->join('tblposition', 'tblposition.pos_id = tbluser.pos_id', 'left')
            ->where('tbluser.user_id', $userId)
            ->first();

        return $result ?: null;
    }

    public function getRoleDisplayName(string $role): string
    {
        $roleNames = [
            'E'    => 'Employee',
            'DC'   => 'Division Chief',
            'NMT'  => 'Network Management Team',
            'CMT2' => 'Computer Maintenance Technologist II',
            'NMTH' => 'Network Management Team Head',
            'SDT'  => 'Software Development Team',
            'SDTH' => 'Software Development Team Head',
            'DMT'  => 'Data Management Team',
            'DMTH' => 'Data Management Team Head',
            'A'    => 'Administrator',
        ];

        return $roleNames[$role] ?? $role;
    }

    public function getTeamRoleByHeadRole(string $headRole): ?string
    {
        $headToTeamMap = [
            'SDTH' => 'SDT',
            'DMTH' => 'DMT',
            'NMTH' => 'NMT'
        ];

        return $headToTeamMap[$headRole] ?? null;
    }
}