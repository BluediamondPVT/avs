<?php
namespace App\Controllers;

use App\Models\BlogModel;

class BlogController extends BaseController
{
    protected $blogModel;
    
    public function __construct()
    {
        $this->blogModel = new BlogModel();
        helper(['form', 'url']);
    }

    // List all blogs
    public function index()
    {
        // Check if logged in
        if(!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }
        
        $data['blogs'] = $this->blogModel->orderBy('id', 'DESC')->findAll();
        return view('admin/blogs/list', $data);
    }

    // Show create form
    public function create()
    {
        if(!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }
        return view('admin/blogs/create');
    }

    // Save new blog
    public function store()
    {
        if(!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        // Validate input
        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'description' => 'required|min_length[10]',
            'image' => 'uploaded[image]|max_size[image,2048]|is_image[image]'
        ];

        if(!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Handle image upload
        $image = $this->request->getFile('image');
        $imageName = null;
        
        if($image->isValid() && !$image->hasMoved()) {
            $imageName = $image->getRandomName();
            // Upload to public/uploads folder
            $image->move(FCPATH . 'uploads', $imageName);
        }

        // Save to database
        $this->blogModel->save([
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'image' => $imageName
        ]);

        session()->setFlashdata('success', 'Blog created successfully!');
        return redirect()->to('/admin/blogs');
    }

    // Show edit form
    public function edit($id)
    {
        if(!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }
        
        $data['blog'] = $this->blogModel->find($id);
        
        if(!$data['blog']) {
            session()->setFlashdata('error', 'Blog not found');
            return redirect()->to('/admin/blogs');
        }
        
        return view('admin/blogs/edit', $data);
    }

    // Update blog
    public function update($id)
    {
        if(!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        // Validate input
        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'description' => 'required|min_length[10]'
        ];

        if(!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Handle new image upload
        $image = $this->request->getFile('image');
        if($image && $image->isValid() && !$image->hasMoved()) {
            $imageName = $image->getRandomName();
            $image->move(FCPATH . 'uploads', $imageName);
            $data['image'] = $imageName;
            
            // Delete old image
            $oldBlog = $this->blogModel->find($id);
            if($oldBlog && $oldBlog['image'] && file_exists(FCPATH . 'uploads/' . $oldBlog['image'])) {
                unlink(FCPATH . 'uploads/' . $oldBlog['image']);
            }
        }

        $this->blogModel->update($id, $data);
        
        session()->setFlashdata('success', 'Blog updated successfully!');
        return redirect()->to('/admin/blogs');
    }

    // Delete blog
    public function delete($id)
    {
        if(!session()->get('logged_in')) {
            return redirect()->to('/admin/login');
        }

        $blog = $this->blogModel->find($id);
        
        if($blog) {
            // Delete image file
            if($blog['image'] && file_exists(FCPATH . 'uploads/' . $blog['image'])) {
                unlink(FCPATH . 'uploads/' . $blog['image']);
            }
            
            $this->blogModel->delete($id);
            session()->setFlashdata('success', 'Blog deleted successfully!');
        } else {
            session()->setFlashdata('error', 'Blog not found');
        }
        
        return redirect()->to('/admin/blogs');
    }
}
