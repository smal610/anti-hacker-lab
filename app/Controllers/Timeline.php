<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class Timeline extends Controller
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $query = $this->db->query("SELECT * FROM posts ORDER BY created_at DESC");
        $data['posts'] = $query->getResultArray();

        return view('timeline_view', $data);
    }

    // VULNERABLE POST METHOD (XSS & CSRF Exploit Target)
    public function submitVulnerable()
    {
        $author = $this->request->getPost('author');
        $content = $this->request->getPost('content');

        // Missing validation and sanitization
        $this->db->query("INSERT INTO posts (author, content) VALUES (?, ?)", [$author, $content]);

        return redirect()->to(base_url('timeline'))->with('status', 'Post added raw (Vulnerable Mode)!');
    }

    // SECURE POST METHOD (Mitigated Target)
    public function submitSecure()
    {
        // 1. Validate Input (Layered Security)
        if (!$this->validate([
            'author'  => 'required|min_length[3]|max_length[50]',
            'content' => 'required|min_length[5]'
        ])) {
            return redirect()->to(base_url('timeline'))->with('error', 'Invalid input data.');
        }

        $author = $this->request->getPost('author');
        $content = $this->request->getPost('content');

        // Insert into DB
        $this->db->query("INSERT INTO posts (author, content) VALUES (?, ?)", [$author, $content]);

        return redirect()->to(base_url('timeline'))->with('status', 'Post added securely!');
    }
}