<?php
namespace App\Controllers;

use App\Models\BlogModel;

class Frontend extends BaseController
{
    protected $blogModel;
    
    public function __construct()
    {
        $this->blogModel = new BlogModel();
    }

    // Home page
    public function index()
    {
        $data['title'] = 'Home - AVS';
        $data['latest_blogs'] = $this->blogModel->orderBy('id', 'DESC')->limit(3)->findAll();
        return view('frontend/home', $data);
    }

    // About page
    public function about()
    {
        $data['title'] = 'About Us - AVS';
        return view('frontend/about', $data);
    }

    // Industry page
    public function industry()
    {
        $data['title'] = 'Industry - AVS';
        return view('frontend/industry', $data);
    }

    // Our Expertise page
    public function expertise()
    {
        $data['title'] = 'Our Expertise - AVS';
        return view('frontend/expertise', $data);
    }

    // Knowledge Hub page - FIXED: Now fetches blogs
    public function knowledgeHub()
    {
        $data['title'] = 'Knowledge Hub - AVS';
        
        // Fetch all blogs with pagination
        $data['blogs'] = $this->blogModel->orderBy('id', 'DESC')->paginate(9);
        $data['pager'] = $this->blogModel->pager;
        
        return view('frontend/knowledge_hub', $data);
    }

    // Contact page
    public function contact()
    {
        $data['title'] = 'Contact Us - AVS';
        return view('frontend/contact', $data);
    }

    // All Blogs page (Dynamic)
    public function blogs()
    {
        $data['title'] = 'Blog - AVS';
        $data['blogs'] = $this->blogModel->orderBy('id', 'DESC')->paginate(9);
        $data['pager'] = $this->blogModel->pager;
        return view('frontend/blogs', $data);
    }

    // Single Blog Detail page (Dynamic)
    public function blogDetail($id)
    {
        $blog = $this->blogModel->find($id);
        
        if(!$blog) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        $data['title'] = $blog['title'] . ' - AVS Blog';
        $data['blog'] = $blog;
        return view('frontend/blog_detail', $data);
    }

    // Contact form submission
    public function submitContact()
    {
        // Handle contact form submission
        $validation = \Config\Services::validation();
        
        $validation->setRules([
            'name' => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'message' => 'required|min_length[10]'
        ]);

        if(!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Here you can save to database or send email
        // For now, just show success message
        session()->setFlashdata('success', 'Thank you! We will contact you soon.');
        return redirect()->to('/contact');
    }
}
