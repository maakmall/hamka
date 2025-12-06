<?php

namespace App\Validation;

use Config\Database;
use App\Models\Management;
use App\Models\Registration;
use App\Models\User;

class CustomValidation
{
    private Management $management;

    public function __construct()
    {
        $this->management = new Management();
    }

    public function is_exist(?string $str, string $field, array $data): bool
    {
        [$table, $field] = array_map('trim', explode('.', $field));

        $row = Database::connect($data['DBGroup'] ?? null)
            ->table($table)
            ->select('1')
            ->where($field, $str)
            ->limit(1);

        return $row->get()->getRow() !== null;
    }

    public function is_member_exist(?string $str, string $ignore, array $data): bool
    {
        $row = $this->management
            ->where('member_id', $str)
            ->where('period_id', $data['period_id']);

        if ($ignore) {
            $row = $this->management
                ->where('member_id', $str)
                ->where('period_id', $data['period_id'])
                ->where('id !=', $ignore);
        }

        return $row->findAll() == null;
    }

    public function is_position_exist(?string $str, string $ignore, array $data): bool
    {
        $row = $this->management
            ->where('position_id', $str)
            ->where('department_id', $data['department_id'])
            ->where('period_id',  $data['period_id']);

        if ($ignore) {
            $row = $this->management
                ->where('position_id', $str)
                ->where('department_id', $data['department_id'])
                ->where('period_id',  $data['period_id'])
                ->where('id !=', $ignore);
        }

        return $row->findAll() == null;
    }

    public function is_registered(?string $str, string $ignore, array $data): bool
    {
        $registration = new Registration();

        $row = $registration
            ->where('recruitment_id', $data['recruitment_id'])
            ->where('nim', $str);

        if ($ignore) {
            $row = $registration
                ->where('recruitment_id', $data['recruitment_id'])
                ->where('nim', $str)
                ->where('id !=', $ignore);
        }

        return $row->findAll() == null;
    }

    public function greater(?string $str, ?string $field = null, array $data)
    {
        return $str > $data[$field];
    }

    public function smaller(?string $str, ?string $field = null, array $data)
    {
        return $str < $data[$field];
    }
}
