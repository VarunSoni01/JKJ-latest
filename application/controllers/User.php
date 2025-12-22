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

    public function getCampaigns()
    {
        // Get all active campaigns
        $this->db->select('campaign_uid as campaign_id, campaign_name, campaign_thumbnail');
        $this->db->order_by('campaign_addedon', 'DESC');
        $campaigns = $this->db->get('campaigns')->result_array();

        $response = array(
            'status' => 'success',
            'campaigns' => $campaigns
        );

        header('Content-Type: application/json');
        echo json_encode($response);
    }

    public function checkUserStatus()
    {
        // Get JSON input
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        $mobile_number = isset($data['mobile_number']) ? trim($data['mobile_number']) : '';

        if (empty($mobile_number)) {
            $response = array(
                'status' => 'error',
                'message' => 'Mobile number is required'
            );
            header('Content-Type: application/json');
            echo json_encode($response);
            return;
        }

        // Check if user exists in database
        $this->db->where('user_number', $mobile_number);
        $user = $this->db->get('user')->row();

        if (!$user) {
            $response = array(
                'status' => 'success',
                'exists' => false,
                'message' => 'User not found'
            );
        } else {
            $response = array(
                'status' => 'success',
                'exists' => true,
                'user_status' => $user->user_status,
                'user_uid' => $user->user_uid
            );
        }

        header('Content-Type: application/json');
        echo json_encode($response);
    }

    public function getCampaignImages($campaign_uid)
    {
        if (empty($campaign_uid)) {
            $response = array(
                'status' => 'error',
                'message' => 'Campaign UID is required'
            );
            header('Content-Type: application/json');
            echo json_encode($response);
            return;
        }

        // First get the campaign's internal ID from campaign_uid
        $this->db->select('idcampaign');
        $this->db->where('campaign_uid', $campaign_uid);
        $campaign = $this->db->get('campaigns')->row_array();

        if (empty($campaign)) {
            return array();
        }

        // Fetch images for this campaign
        $this->db->select('campaign_image_uid as image_id, campaign_image_url as image_path, campaign_image_position as position, campaign_image_status as status, campaign_image_addedon as uploaded_on');
        $this->db->where('campaign_idcampaign', $campaign['idcampaign']);
        $this->db->order_by('position', 'ASC');
        $query = $this->db->get('campaign_images');

        $images = $query->result_array();



        $response = array(
            'status' => 'success',
            'images' => $images
        );

        header('Content-Type: application/json');
        echo json_encode($response);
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
        // Testing Plan
            // array(
            //     'id' => 'testing_plan',
            //     'name' => 'Basic test plan',
            //     'price' => '1',
            //     'currency' => 'INR',
            //     'features' => array(
            //         'Complete digital ePaper access',
            //         'All content included',
            //         '1 year subscription',
            //         'Email support'
            //     )
            // );
        $plans = array(
            
        
            
            // Rural Women Plan
            array(
                'id' => 'plan_rural_women',
                'name' => 'Rural Women',
                'price' => 37,
                'currency' => 'INR',
                'features' => array(
                    'Complete digital ePaper access',
                    'All content included',
                    '1 year subscription',
                    'Email support'
                )
            ),
            // Students Plan
            array(
                'id' => 'plan_students',
                'name' => 'Students',
                'price' => 77,
                'currency' => 'INR',
                'features' => array(
                    'Complete digital ePaper access',
                    'All content included',
                    '1 year subscription',
                    'Email support'
                )
            ),
            // Family Plan
            array(
                'id' => 'plan_family',
                'name' => 'Family',
                'price' => 130,
                'currency' => 'INR',
                'features' => array(
                    'Complete digital ePaper access',
                    'All content included',
                    '1 year subscription',
                    'Priority support'
                )
            ),
            // Print Papers Plan
            array(
                'id' => 'plan_print',
                'name' => 'Print Papers',
                'price' => 250,
                'currency' => 'INR',
                'features' => array(
                    'Physical hard copy delivered',
                    'Complete digital ePaper access',
                    'All content included',
                    '1 year subscription',
                    'Priority support',
                    'Shipping included'
                )
            ),
        );

        $data = array('plans' => $plans);
        $this->load->view('user/user-plans', $data);
    }

    public function validateUserToken()
    {
        // Set JSON response header
        header('Content-Type: application/json');

        // Read JSON input
        $input = json_decode(file_get_contents('php://input'), true);

        $userNumber = isset($input['user_number']) ? $input['user_number'] : null;
        $userToken = isset($input['user_token']) ? $input['user_token'] : null;

        if (empty($userNumber) || empty($userToken)) {
            echo json_encode(array('success' => false, 'message' => 'User number and token are required.'));
            return;
        }

        $isValid = $this->User_model->check_valid_user($userNumber, $userToken);

        if ($isValid) {
            echo json_encode(array('success' => true, 'message' => 'Valid user token.'));
        } else {
            echo json_encode(array('success' => false, 'message' => 'Invalid user token.'));
        }
    }

    public function updateUserToken()
    {
        // Set JSON response header
        header('Content-Type: application/json');

        // Read JSON input
        $input = json_decode(file_get_contents('php://input'), true);

        $userNumber = isset($input['user_number']) ? $input['user_number'] : null;
        $newToken = $this->User_model->generate_user_token();

        if (empty($userNumber) || empty($newToken)) {
            echo json_encode(array('success' => false, 'message' => 'User number and new token are required.'));
            return;
        }

        $isUpdated = $this->User_model->update_user_token($userNumber, $newToken);

        $res = array();
        $res['userToken'] = $newToken;
        $res['userNumber'] = $userNumber;
        $res['isVerified'] = true;
        $res['verificationTime'] = date('Y-m-d H:i:s');
        $res['expiryTime'] = date('Y-m-d H:i:s', strtotime('+1 year'));

        if ($isUpdated) {
            echo json_encode(array('success' => true, 'message' => 'User token updated successfully.', 'data' => $res));
        } else {
            echo json_encode(array('success' => false, 'message' => 'Failed to update user token.'));
        }
    }

    public function fetchCampaigns()
    {
        // Set JSON response header
        header('Content-Type: application/json');

        // Simulated campaign data
        $campaigns = $this->User_model->get_all_campaigns();

        echo json_encode(array('success' => true, 'campaigns' => $campaigns));
    }

    public function getCampaignDetails($campaignId)
    {
        // Set JSON response header
        header('Content-Type: application/json');

        // Simulated campaign detail data
        $campaignDetails = $this->User_model->get_campaign_details($campaignId);

        if ($campaignDetails) {
            echo json_encode(array('success' => true, 'campaign' => $campaignDetails));
        } else {
            echo json_encode(array('success' => false, 'message' => 'Campaign not found.'));
        }
    }
    

    public function logout()
    {
        // Load logout view that will clear localStorage and redirect
        $this->load->view('user/logout');
    }

    public function testing()
    {
        // $this->load->view('user/user-dashboard');
        // $this->load->view('user/payment-result');
        // $this->load->view('user/campaigns');
        // $this->load->view('user/payment-result');
        // $this->load->view('user/payment-result');
    }
}
