<?php

namespace App\Controllers;

use CodeIgniter\Database\ConnectionInterface;

class ReservationController extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        helper(['form', 'url']);
    }

    public function store()
    {
        // Validation rules
        $rules = [
            'customer_name' => 'required|max_length[100]',
            'email' => 'required|valid_email|max_length[100]',
            'reservation_date' => 'required|valid_date',
            'guests' => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Please fill in all fields correctly.');
        }

        // Insert data into the reservations table
        $data = [
            'customer_name' => $this->request->getPost('customer_name'),
            'email' => $this->request->getPost('email'),
            'reservation_date' => $this->request->getPost('reservation_date'),
            'guests' => $this->request->getPost('guests')
        ];

        $this->db->table('reservations')->insert($data);

        return redirect()->to('/')->with('success', '🎉 Your table has been reserved successfully! We look forward to seeing you.');
    }
}