<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\CommentModel;
use App\Models\TicketModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Tickets extends BaseController
{
    private function isAgent(): bool
    {
        return in_array(session()->get('user_role'), ['admin', 'agent'], true);
    }

    /**
     * Loads a ticket the current user may see, or shows a 404.
     * Requesters can only see their own tickets.
     */
    private function findVisibleTicket(int $id): array
    {
        $ticket = (new TicketModel())->findWithDetails($id);

        if ($ticket === null) {
            throw PageNotFoundException::forPageNotFound('Ticket not found.');
        }
        if (! $this->isAgent() && (int) $ticket['requester_id'] !== (int) session()->get('user_id')) {
            throw PageNotFoundException::forPageNotFound('Ticket not found.');
        }

        return $ticket;
    }

    public function index()
    {
        $status   = $this->request->getGet('status');
        $priority = $this->request->getGet('priority');

        $requesterId = $this->isAgent() ? null : (int) session()->get('user_id');

        return view('tickets/index', [
            'tickets'    => (new TicketModel())->listWithDetails($status, $priority, $requesterId),
            'status'     => $status,
            'priority'   => $priority,
            'statuses'   => TicketModel::STATUSES,
            'priorities' => TicketModel::PRIORITIES,
        ]);
    }

    public function new()
    {
        return view('tickets/new', [
            'categories' => (new CategoryModel())->orderBy('name')->findAll(),
            'priorities' => TicketModel::PRIORITIES,
        ]);
    }

    public function create()
    {
        $rules = [
            'title'       => 'required|min_length[5]|max_length[200]',
            'description' => 'required|min_length[10]',
            'category_id' => 'required|is_not_unique[categories.id]',
            'priority'    => 'required|in_list[' . implode(',', TicketModel::PRIORITIES) . ']',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $id = (new TicketModel())->insert([
            'requester_id' => (int) session()->get('user_id'),
            'category_id'  => (int) $this->request->getPost('category_id'),
            'title'        => $this->request->getPost('title'),
            'description'  => $this->request->getPost('description'),
            'priority'     => $this->request->getPost('priority'),
            'status'       => 'open',
        ]);

        return redirect()->to('/tickets/' . $id)->with('success', 'Ticket created.');
    }

    public function show(int $id)
    {
        $ticket = $this->findVisibleTicket($id);

        return view('tickets/show', [
            'ticket'   => $ticket,
            'comments' => (new CommentModel())->forTicket($id),
            'isAgent'  => $this->isAgent(),
            'agents'   => $this->isAgent() ? (new UserModel())->agents() : [],
            'statuses' => TicketModel::STATUSES,
        ]);
    }

    public function update(int $id)
    {
        $this->findVisibleTicket($id);

        $rules = [
            'status'      => 'required|in_list[' . implode(',', TicketModel::STATUSES) . ']',
            'assigned_to' => 'permit_empty|is_not_unique[users.id]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $assignedTo = $this->request->getPost('assigned_to');

        (new TicketModel())->update($id, [
            'status'      => $this->request->getPost('status'),
            'assigned_to' => $assignedTo === '' || $assignedTo === null ? null : (int) $assignedTo,
        ]);

        return redirect()->to('/tickets/' . $id)->with('success', 'Ticket updated.');
    }

    public function addComment(int $id)
    {
        $this->findVisibleTicket($id);

        if (! $this->validate(['body' => 'required|min_length[2]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new CommentModel())->insert([
            'ticket_id' => $id,
            'user_id'   => (int) session()->get('user_id'),
            'body'      => $this->request->getPost('body'),
        ]);

        return redirect()->to('/tickets/' . $id)->with('success', 'Comment added.');
    }
}