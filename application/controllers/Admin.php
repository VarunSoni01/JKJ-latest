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
        $this->load->view('admin/admin-login');
    }

    public function dashboard()
    {
        $this->load->view('admin/admin-dashboard');
    }
}
