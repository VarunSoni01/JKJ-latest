<?php

class User extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function index()
    {
        $this->load->view('user/user-login');
    }

    public function showCampaignsList()
    {
        $this->load->view('user/campaigns');
    }

    public function showCampaign($campaignName)
    {
        if (empty($campaignName)) {
            redirect(base_url() . 'campaigns');
            return;
        }
        $data = array('campaignName' => $campaignName);
        $this->load->view('user/campaign-detail', $data);
    }

    public function userAuthorised()
    {
        $this->load->view('user/user-authorised');
    }

    public function showUserDashboard()
    {
        $this->load->view('user/user-dashboard');
    }
}
