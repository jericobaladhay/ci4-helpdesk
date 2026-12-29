<?php

namespace App\Models;

use CodeIgniter\Model;

class CommentModel extends Model
{
    protected $table         = 'ticket_comments';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['ticket_id', 'user_id', 'body'];
    protected $useTimestamps = true;

    public function forTicket(int $ticketId): array
    {
        return $this->select('ticket_comments.*, users.name AS author_name, users.role AS author_role')
            ->join('users', 'users.id = ticket_comments.user_id')
            ->where('ticket_comments.ticket_id', $ticketId)
            ->orderBy('ticket_comments.created_at', 'ASC')
            ->orderBy('ticket_comments.id', 'ASC')
            ->findAll();
    }
}