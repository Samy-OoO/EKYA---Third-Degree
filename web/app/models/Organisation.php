<?php
class Organisation
{
    public static function all()
    {
        return Database::fetchAll(
            'SELECT o.*, (SELECT COUNT(*) FROM users u WHERE u.organisation_id = o.id) AS members
             FROM organisations o ORDER BY o.name'
        );
    }
}
