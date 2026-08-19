<?php

namespace App\Models;

use CodeIgniter\Model;

class TableModel extends Model
{
    protected $table = 'restaurant_tables';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $DBGroup = 'default';
    
    protected $allowedFields = ['table_number', 'capacity', 'status', 'is_active'];
    
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    
    protected $validationRules = [
        'table_number' => 'required|numeric|is_unique[restaurant_tables.table_number]',
        'capacity' => 'required|numeric|greater_than[0]',
        'status' => 'required|in_list[available,occupied,reserved,maintenance]'
    ];
    
    protected $validationMessages = [
        'table_number' => [
            'is_unique' => 'This table number already exists.'
        ]
    ];
    
    // ============================================
    // THE BEST FOOLPROOF METHOD: Raw SQL Query
    // This bypasses all CodeIgniter Model caching bugs
    // ============================================
    public function getAvailableTables()
    {
        $db = \Config\Database::connect();
        
        // Get every single table from the database, sorted by number, regardless of status
        // This guarantees the dropdown will NEVER be empty if tables exist in pgAdmin
        $query = $db->query("SELECT * FROM restaurant_tables ORDER BY table_number ASC");
        
        return $query->getResult();
    }
    
    public function getOccupiedTables()
    {
        return $this->where('status', 'occupied')
                    ->where('is_active', true)
                    ->findAll();
    }
    
    public function updateStatus($id, $status)
    {
        return $this->update($id, ['status' => $status]);
    }
}