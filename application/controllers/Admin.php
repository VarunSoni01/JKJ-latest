<?php


class Admin extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Admin_model');
    }

    public function index()
    {
        // If already logged in, redirect to dashboard
        if ($this->session->userdata('admin_logged_in')) {
            redirect('admin/dashboard');
        }

        // Handle POST request (form submission)
        if ($this->input->method() === 'post') {
            $this->login();
            return;
        }

        // Show login form
        $this->load->view('admin/admin-login');
    }

    private function login()
    {
        // Get form data
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password', TRUE);
        $remember_me = $this->input->post('remember_me', TRUE);

        // Validate inputs
        if (empty($username) || empty($password)) {
            $this->session->set_flashdata('error', 'Please fill in all fields');
            redirect('admin');
            return;
        }

        // Hardcoded credentials
        $valid_email = 'dr.manoj@jeevankajal.org';
        $valid_password = 'DrManoj!!0109';

        // Verify credentials
        if ($username === $valid_email && $password === $valid_password) {
            // Set session data
            $session_data = array(
                'admin_id' => 1,
                'admin_username' => $username,
                'admin_email' => $username,
                'admin_logged_in' => TRUE
            );
            $this->session->set_userdata($session_data);

            // Set remember me cookie if checked
            if ($remember_me) {
                $cookie = array(
                    'name'   => 'admin_remember',
                    'value'  => base64_encode($username . ':' . md5($password)),
                    'expire' => 30 * 24 * 60 * 60, // 30 days
                    'secure' => FALSE
                );
                $this->input->set_cookie($cookie);
            }

            $this->session->set_flashdata('success', 'Login successful! Welcome back, Dr. Manoj.');
            redirect('admin/dashboard');
        } else {
            $this->session->set_flashdata('error', 'Invalid email or password');
            redirect('admin');
        }
    }

    public function logout()
    {
        // Destroy session
        $this->session->unset_userdata('admin_id');
        $this->session->unset_userdata('admin_username');
        $this->session->unset_userdata('admin_logged_in');
        $this->session->sess_destroy();

        // Delete remember me cookie
        delete_cookie('admin_remember');

        $this->session->set_flashdata('success', 'You have been logged out successfully.');
        redirect('admin');
    }

    public function dashboard()
    {
        // Check if logged in
        if (!$this->session->userdata('admin_logged_in')) {
            $this->session->set_flashdata('error', 'Please login to access the dashboard');
            redirect('admin');
        }

        $this->load->view('admin/admin-dashboard');
    }
}
