<?php
class User
{
    const ROLES = ['reporter', 'volunteer', 'coordinator', 'operator', 'admin'];

    public static function find($id)
    {
        return Database::fetch('SELECT * FROM users WHERE id = ?', [$id]);
    }

    public static function findByEmail($email)
    {
        return Database::fetch('SELECT * FROM users WHERE email = ?', [$email]);
    }

    public static function create($data)
    {
        Database::query(
            'INSERT INTO users (name, email, phone, password_hash, role, verify_code) VALUES (?, ?, ?, ?, ?, ?)',
            [$data['name'], $data['email'], $data['phone'], password_hash($data['password'], PASSWORD_DEFAULT),
             $data['role'], $data['verify_code']]
        );
        return Database::lastId();
    }

    public static function all()
    {
        return Database::fetchAll(
            'SELECT u.*, o.name AS organisation FROM users u LEFT JOIN organisations o ON o.id = u.organisation_id ORDER BY u.created_at DESC'
        );
    }

    public static function update($id, $role, $active, $organisationId)
    {
        Database::query('UPDATE users SET role = ?, is_active = ?, organisation_id = ? WHERE id = ?',
            [$role, $active, $organisationId ?: null, $id]);
    }
}
