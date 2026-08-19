<?php

namespace App\Controllers;

use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected $categoryModel;
    
    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
        helper(['form', 'url']);
    }
    
    public function index()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        // Fetch all categories with their item counts
        $categories = $this->categoryModel->getAllCategoriesWithCount();
        
        $data = [
            'title' => 'Categories',
            'active' => 'categories',
            'categories' => $categories
        ];
        
        // FIXED: Removed 'admin/' from the path to match your folder structure
        return view('categories/index', $data); 
    }
    
    public function create()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        return view('categories/create');
    }
    
    public function store()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]|is_unique[menu_categories.name]',
            'description' => 'permit_empty|max_length[255]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'is_active' => true
        ];
        
        if ($this->categoryModel->insert($data)) {
            return redirect()->to('/categories')->with('success', 'Category added successfully!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to add category');
        }
    }
    
    public function edit($id)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $category = $this->categoryModel->find($id);
        if (!$category) {
            return redirect()->to('/categories')->with('error', 'Category not found');
        }
        
        return view('categories/edit', ['category' => $category]);
    }
    
    public function update($id)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $rules = [
            'name' => "required|min_length[3]|max_length[100]|is_unique[menu_categories.name,id,{$id}]",
            'description' => 'permit_empty|max_length[255]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description')
        ];
        
        if ($this->categoryModel->update($id, $data)) {
            return redirect()->to('/categories')->with('success', 'Category updated successfully!');
        } else {
            return redirect()->back()->withInput()->with('error', 'Failed to update category');
        }
    }
    
    public function toggle($id)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $category = $this->categoryModel->find($id);
        if (!$category) {
            return redirect()->to('/categories')->with('error', 'Category not found');
        }
        
        $newStatus = !$category->is_active;
        $this->categoryModel->update($id, ['is_active' => $newStatus]);
        
        $statusText = $newStatus ? 'activated' : 'deactivated';
        return redirect()->to('/categories')->with('success', "Category {$statusText} successfully!");
    }
    
    public function delete($id)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }
        
        $category = $this->categoryModel->find($id);
        if (!$category) {
            return redirect()->to('/categories')->with('error', 'Category not found');
        }
        
        // Check if category has items
        $categoryWithItems = $this->categoryModel->getCategoryWithItems($id);
        $itemCount = $categoryWithItems->item_count ?? 0;
        
        if ($itemCount > 0) {
            return redirect()->to('/categories')->with('error', 'Cannot delete category with existing menu items.');
        }
        
        if ($this->categoryModel->delete($id)) {
            return redirect()->to('/categories')->with('success', 'Category deleted successfully!');
        } else {
            return redirect()->to('/categories')->with('error', 'Failed to delete category');
        }
    }
}