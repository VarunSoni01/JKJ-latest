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

    public function showPlans()
    {
        $plans = array(
            // Basic: digital paper + support
            array(
                'id' => 'plan_basic',
                'name' => 'Basic',
                'price' => 20,
                'currency' => 'INR',
                'features' => array(
                    'Digital copy (PDF) available',
                    'Email support'
                )
            ),
            // Pro: includes hard copy
            array(
                'id' => 'plan_pro',
                'name' => 'Pro',
                'price' => 250,
                'currency' => 'INR',
                'features' => array(
                    'Everything in Basic',
                    'Priority support',
                    'Physical hard copy available (shipping may apply)',
                    'Advanced analytics'
                )
            ),
        );

        $data = array('plans' => $plans);
        $this->load->view('user/user-plans', $data);
    }
}
