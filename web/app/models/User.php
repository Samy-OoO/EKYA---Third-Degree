<?php
class User
{
    public static function find($id)
    {
        return Database::fetch('SELECT * FROM users WHERE id = ?', [$id]);
    }

    public static function findByEmail($email)
    {
        return Database::fetch('SELECT * FROM users WHERE email = ?', [$email]);
    }
}
