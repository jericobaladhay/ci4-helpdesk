<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketModel extends Model
{
    public const STATUSES   = ['open', 'in_progress', 'resolved', 'closed'];
    public const PRIORITIES = ['low', 'medium', 'high'];

    protected $table         = 'tickets';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['requester_id', 'assigned_to', 'category_id', 'title', 'description', 'priority', 'status'];
    protected $useTimestamps = true;

    /**
     * Tickets with requester, agent and category names.
     * $requesterId limits the list to one requester's own tickets.
     */
    public function listWithDetails(?string $status = null, ?string $priority = null, ?int $requesterId = null): array
    {
        $builder = $this->select('tickets.*, r.name AS requester_name, a.name AS agent_name, c.name AS category_name')
            ->join('users r', 'r.id = tickets.requester_id')
            ->join('users a', 'a.id = tickets.assigned_to', 'left')
            ->join('categories c', 'c.id = tickets.category_id');

        if ($status !== null && $status !== '') {
            $builder->where('tickets.status', $status);
        }
        if ($priority !== null && $priority !== '') {
            $builder->where('tickets.priority', $priority);
        }
        if ($requesterId !== null) {
            $builder->where('tickets.requester_id', $requesterId);
        }

        return $builder->orderBy('tickets.created_at', 'DESC')->orderBy('tickets.id', 'DESC')->findAll();
    }

    public function findWithDetails(int $id): ?array
    {
        return $this->select('tickets.*, r.name AS requester_name, a.name AS agent_name, c.name AS category_name')
            ->join('users r', 'r.id = tickets.requester_id')
            ->join('users a', 'a.id = tickets.assigned_to', 'left')
            ->join('categories c', 'c.id = tickets.category_id')
            ->where('tickets.id', $id)
            ->first();
    }
}