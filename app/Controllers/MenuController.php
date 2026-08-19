<?php

namespace App\Controllers;

use App\Models\MenuItemModel;
use App\Models\CategoryModel;

class MenuController extends BaseController
{
    protected $menuItemModel;
    protected $categoryModel;
    
    public function __construct()
    {
        $this->menuItemModel = new MenuItemModel();
        $this->categoryModel = new CategoryModel();
        helper(['form', 'url']);
    }
    
    public function index()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $data = [
            'title' => 'Menu Items',
            'active' => 'menu', // <--- ADDED
            'menu_items' => $this->menuItemModel->getMenuItemsWithCategory()
        ];
        
        return view('menu_items/index', $data);
    }
    
    public function create()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }
        
        $data = [
            'title' => 'Add Menu Item',
            'categories' => $this->categoryModel->getActiveCategories()
        ];
        
        return view('menu_items/create', $data);
    }
    
    public function store()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }
        
        $rules = [
            'category_id' => 'required|numeric|is_not_unique[menu_categories.id]',
            'name' => 'required|min_length[2]|max_length[100]',
            'price' => 'required|numeric|greater_than[0]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'category_id' => $this->request->getPost('category_id'),
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'is_available' => $this->request->getPost('is_available') ?? true
        ];
        
        if ($this->menuItemModel->insert($data)) {
            return redirect()->to('/menu')->with('success', 'Menu item added successfully!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to add menu item');
        }
    }
    
    public function edit($id)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }
        
        $menuItem = $this->menuItemModel->find($id);
        if (!$menuItem) {
            return redirect()->to('/menu')->with('error', 'Menu item not found');
        }
        
        $data = [
            'title' => 'Edit Menu Item',
            'menu_item' => $menuItem,
            'categories' => $this->categoryModel->getActiveCategories()
        ];
        
        return view('menu_items/edit', $data);
    }
    
    public function update($id)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }
        
        $rules = [
            'category_id' => 'required|numeric|is_not_unique[menu_categories.id]',
            'name' => 'required|min_length[2]|max_length[100]',
            'price' => 'required|numeric|greater_than[0]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'category_id' => $this->request->getPost('category_id'),
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'is_available' => $this->request->getPost('is_available') ?? false
        ];
        
        if ($this->menuItemModel->update($id, $data)) {
            return redirect()->to('/menu')->with('success', 'Menu item updated successfully!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to update menu item');
        }
    }
    
    public function delete($id)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }
        
        if ($this->menuItemModel->delete($id)) {
            return redirect()->to('/menu')->with('success', 'Menu item deleted successfully!');
        } else {
            return redirect()->to('/menu')->with('error', 'Failed to delete menu item');
        }
    }
    
    public function toggle($id)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Access denied');
        }
        
        $menuItem = $this->menuItemModel->find($id);
        if (!$menuItem) {
            return redirect()->to('/menu')->with('error', 'Menu item not found');
        }
        
        $newStatus = !$menuItem->is_available;
        if ($this->menuItemModel->update($id, ['is_available' => $newStatus])) {
            $status = $newStatus ? 'available' : 'unavailable';
            return redirect()->to('/menu')->with('success', "Menu item is now {$status}!");
        } else {
            return redirect()->to('/menu')->with('error', 'Failed to update menu item status');
        }
    }
}