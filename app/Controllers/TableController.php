<?php

namespace App\Controllers;

use App\Models\TableModel;

class TableController extends BaseController
{
    protected $tableModel;
    
    public function __construct()
    {
        $this->tableModel = new TableModel();
        helper(['form', 'url']);
    }
    
    public function index()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $data = [
            'title' => 'Restaurant Tables',
            'active' => 'tables', // <--- ADDED THIS LINE!
            'tables' => $this->tableModel->orderBy('table_number', 'ASC')->findAll()
        ];
        
        return view('tables/index', $data);
    }
    
    // ============================================
    // FIXED: Added validation to the data array
    // ============================================
    public function create()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $data = [
            'title' => 'Add New Table',
            'validation' => \Config\Services::validation()
        ];
        
        return view('tables/create', $data);
    }
    
    public function store()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $rules = [
            'table_number' => 'required|numeric|is_unique[restaurant_tables.table_number]',
            'capacity' => 'required|numeric|greater_than[0]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'table_number' => $this->request->getPost('table_number'),
            'capacity' => $this->request->getPost('capacity'),
            'status' => 'available',
            'is_active' => true
        ];
        
        if ($this->tableModel->insert($data)) {
            return redirect()->to('/tables')->with('success', 'Table added successfully!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to add table');
        }
    }
    
    // ============================================
    // FIXED: Added validation to the data array
    // ============================================
    public function edit($id)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $table = $this->tableModel->find($id);
        if (!$table) {
            return redirect()->to('/tables')->with('error', 'Table not found');
        }
        
        $data = [
            'title' => 'Edit Table',
            'table' => $table,
            'validation' => \Config\Services::validation()
        ];
        
        return view('tables/edit', $data);
    }
    
    public function update($id)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $rules = [
            'table_number' => "required|numeric|is_unique[restaurant_tables.table_number,id,{$id}]",
            'capacity' => 'required|numeric|greater_than[0]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'table_number' => $this->request->getPost('table_number'),
            'capacity' => $this->request->getPost('capacity')
        ];
        
        if ($this->tableModel->update($id, $data)) {
            return redirect()->to('/tables')->with('success', 'Table updated successfully!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to update table');
        }
    }
    
    public function delete($id)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $table = $this->tableModel->find($id);
        if (!$table) {
            return redirect()->to('/tables')->with('error', 'Table not found');
        }
        
        // Check if table has active orders
        $db = \Config\Database::connect();
        $activeOrder = $db->query("SELECT id FROM orders WHERE table_id = ? AND status != 'completed'", [$id])->getRow();
        
        if ($activeOrder) {
            return redirect()->to('/tables')->with('error', 'Cannot delete table with active orders.');
        }
        
        if ($this->tableModel->delete($id)) {
            return redirect()->to('/tables')->with('success', 'Table deleted successfully!');
        } else {
            return redirect()->to('/tables')->with('error', 'Failed to delete table');
        }
    }
    
    public function updateStatus()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status');
        
        if ($this->tableModel->update($id, ['status' => $status])) {
            return redirect()->to('/tables')->with('success', 'Table status updated!');
        } else {
            return redirect()->to('/tables')->with('error', 'Failed to update status');
        }
    }
}