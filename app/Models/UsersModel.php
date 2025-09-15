<?php

namespace App\Models;

use CodeIgniter\Model;

class UsersModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = ['username', 'password', 'role_id'];
    
    public function getUsers()
    {
        return $this->select('users.id, users.email, roles.role')
                    ->join('roles', 'roles.id = users.role_id')
                    ->findAll();
    }

    public function getUserById($id)
    {
        return $this->where('id', $id)
                    ->first();
    }

    public function login($email, $password)
    {
        $user = $this->where('email', $email)->first();

        if (!$user) {
            return null;
        }

        if (password_verify($password, $user['password'])) {
            return $user;
        } else {
            return null;
        }
    }

    public function getUsersByOrganization($organizationId)
    {
        return $this->select('
            users.id,
            users.email,
            users.year_level,
            users.program,
            users.role_id,
            roles.role,
            organizations.organization_name
        ')
        ->join('roles','roles.id = users.role_id', 'left')
        ->join('organizations', 'organizations.id = organization_id','left')
        ->where('organization_id', $organizationId)
        ->findAll();
    }

    public function getUserInAnOrganization($userId, $organizationId) 
    {
        return $this->select('
                users.id,
                users.email,
                users.year_level,
                users.program,
                users.role_id,
                roles.role,
                organizations.organization_name
            ')
            ->join('roles', 'roles.id = users.role_id', 'left')
            ->join('organizations', 'organizations.id = users.organization_id', 'left')
            ->where('users.id', $userId)
            ->where('users.organization_id', $organizationId)
            ->first();
    }
    
    public function searchUsersInOrganization($query, $organizationId)
    {
        return $this->select('
                    users.id,
                    users.email,
                    users.year_level,
                    users.program,
                    users.role_id,
                    roles.role,
                    organizations.organization_name
                ')
                ->join('roles', 'roles.id = users.role_id', 'left')
                ->join('organizations', 'organizations.id = users.organization_id', 'left')
                ->where('users.organization_id', $organizationId)
                ->groupStart()
                    ->like('users.id', $query)
                    ->orLike('users.email', $query)
                ->groupEnd()
                ->findAll();
    }

    public function studentExistsInOrganization($studentId, $organizationId) 
    {
        return $this->where('id', $studentId)
                    ->where('organization_id', $organizationId)
                    ->where('role_id', 3) // Assuming role_id 3 corresponds to 'student'
                    ->first() !== null;
    }

    public function updateRole($userId, $roleId) 
    {
        return $this->update($userId, ['role_id' => $roleId]);
    }

}