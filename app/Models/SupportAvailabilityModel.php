<?php

namespace App\Models;

use CodeIgniter\Model;

class SupportAvailabilityModel extends Model
{
    protected $table      = 'tblsupportavailability';
    protected $primaryKey = 'availability_id';

    protected $allowedFields = [
        'user_id',
        'is_available',
        'last_activity'
    ];

    protected $returnType = 'array';


    public function getAvailableSupport(string $team = null): array
    {
        $builder = $this->select('tblsupportavailability.*, tbluser.firstName, tbluser.lastName, tbluser.role')
                        ->join('tbluser', 'tbluser.user_id = tblsupportavailability.user_id')
                        ->where('tblsupportavailability.is_available', 1);

        if ($team) {
            $roles = $this->getTeamRoles($team);
            $builder->whereIn('tbluser.role', $roles);
        } else {
            $builder->whereIn('tbluser.role', ['NMT', 'NMTH', 'SDT', 'SDTH', 'DMT', 'DMTH']);
        }

        return $builder->orderBy('tblsupportavailability.last_activity', 'ASC')
                       ->findAll();
    }


    public function setAvailability(int $userId, bool $isAvailable): bool
    {
        $existing = $this->where('user_id', $userId)->first();

        if ($existing) {
            return $this->update($existing['availability_id'], [
                'is_available' => $isAvailable ? 1 : 0,
                'last_activity' => date('Y-m-d H:i:s')
            ]);
        } else {
            return $this->insert([
                'user_id' => $userId,
                'is_available' => $isAvailable ? 1 : 0
            ]) !== false;
        }
    }

    public function updateActivity(int $userId): bool
    {
        $existing = $this->where('user_id', $userId)->first();

        if ($existing) {
            return $this->update($existing['availability_id'], [
                'last_activity' => date('Y-m-d H:i:s')
            ]);
        }

        return false;
    }


    private function getTeamRoles(string $team): array
    {
        $teamRoles = [
            'NMT' => ['NMT', 'NMTH'],
            'SDT' => ['SDT', 'SDTH'],
            'DMT' => ['DMT', 'DMTH']
        ];

        return $teamRoles[$team] ?? [];
    }


    public function getUserAvailability(int $userId): ?array
    {
        return $this->where('user_id', $userId)->first();
    }
}

