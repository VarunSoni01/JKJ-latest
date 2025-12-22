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

    /**
     * Send OTP to old subscriber with validation
     * Steps:
     * 1. Check if user exists
     * 2. Check if user is active
     * 3. Check if user plan expiry is valid
     * 4. Send OTP if all validations pass
     */
    public function sendOtpToOldSubscriber()
    {
        // Set JSON response header
        header('Content-Type: application/json');

        // Get JSON input
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        $mobile_number = isset($data['mobile_number']) ? trim($data['mobile_number']) : '';

        // Validate mobile number format
        if (empty($mobile_number)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Mobile number is required'
            ]);
            return;
        }

        // Validate 10-digit mobile number
        if (!preg_match('/^\d{10}$/', $mobile_number)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid mobile number format. Please enter 10 digits.'
            ]);
            return;
        }

        // Step 1: Check if user exists
        $user = $this->User_model->get_user_by_number($mobile_number);

        if (empty($user)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'User not available. Please recharge.',
                'code' => 'USER_NOT_FOUND'
            ]);
            return;
        }

        // Step 2: Check if user is active
        if ($user['user_status'] !== 'ACTIVE') {
            echo json_encode([
                'status' => 'error',
                'message' => 'User is inactive. Please recharge your account.',
                'code' => 'USER_INACTIVE'
            ]);
            return;
        }

        // Step 3: Check if plan expiry is available and valid
        $current_date = date('Y-m-d H:i:s');

        // Check if plan expiry is null, empty, or default invalid date
        if (
            empty($user['user_planexpiry']) ||
            $user['user_planexpiry'] == '0000-00-00 00:00:00' ||
            $user['user_planexpiry'] == null
        ) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Plan not found. Please recharge your account.',
                'code' => 'PLAN_NOT_FOUND'
            ]);
            return;
        }

        // Check if plan expiry date has passed
        if (strtotime($user['user_planexpiry']) < strtotime($current_date)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Your plan has expired. Please recharge your account.',
                'code' => 'PLAN_EXPIRED'
            ]);
            return;
        }

        // Step 4: All validations passed, send OTP
        $otp_result = $this->sendOtp($mobile_number);

        if ($otp_result['status'] === 'success') {
            echo json_encode([
                'status' => 'success',
                'message' => 'OTP sent successfully',
                'data' => [
                    'mobile_number' => $mobile_number,
                    'sent_at' => date('Y-m-d H:i:s'),
                    'user_uid' => $user['user_uid']
                ]
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to send OTP. Please try again.',
                'error' => isset($otp_result['error']) ? $otp_result['error'] : ''
            ]);
        }
    }

    /**
     * Send OTP to mobile number
     * Generates OTP, stores in database, and sends via SMS
     * 
     * @param string $mobile_number - User's mobile number
     * @return array - ['status' => 'success/error', 'message' => '']
     */
    private function sendOtp($mobile_number)
    {
        try {
            // Generate 6-digit OTP
            $otp = rand(100000, 999999);

            // Store OTP in database with 5 minutes expiry
            $stored = $this->User_model->store_otp($mobile_number, $otp, 5);

            if (!$stored) {
                return [
                    'status' => 'error',
                    'message' => 'Failed to store OTP'
                ];
            }

            // TODO: Send OTP via SMS API (Twilio, MSG91, etc.)
            // Uncomment and configure when SMS API is available:
            // 
            // $api_url = 'https://your-sms-provider.com/api/send';
            // $api_key = 'your_api_key';
            // $message = "Your Jeevan Ka Jal OTP is: {$otp}. Valid for 5 minutes.";
            // 
            // $ch = curl_init();
            // curl_setopt($ch, CURLOPT_URL, $api_url);
            // curl_setopt($ch, CURLOPT_POST, 1);
            // curl_setopt($ch, CURLOPT_POSTFIELDS, [
            //     'api_key' => $api_key,
            //     'mobile' => $mobile_number,
            //     'message' => $message
            // ]);
            // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            // $response = curl_exec($ch);
            // $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            // curl_close($ch);
            // 
            // if ($http_code != 200) {
            //     log_message('error', 'SMS API failed: ' . $response);
            //     return [
            //         'status' => 'error',
            //         'message' => 'Failed to send OTP via SMS'
            //     ];
            // }

            // Log the OTP for testing (remove in production)
            log_message('info', 'OTP generated for ' . $mobile_number . ': ' . $otp);

            return [
                'status' => 'success',
                'message' => 'OTP sent successfully',
                'data' => [
                    'mobile_number' => $mobile_number,
                    'sent_at' => date('Y-m-d H:i:s')
                ]
            ];
        } catch (Exception $e) {
            log_message('error', 'OTP sending failed for ' . $mobile_number . ': ' . $e->getMessage());

            return [
                'status' => 'error',
                'message' => 'Failed to send OTP',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Resend OTP to old subscriber
     * Validates user before resending OTP
     */
    public function resendOtpToOldSubscriber()
    {
        // Set JSON response header
        header('Content-Type: application/json');

        // Get JSON input
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        $mobile_number = isset($data['mobile_number']) ? trim($data['mobile_number']) : '';

        // Validate mobile number format
        if (empty($mobile_number)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Mobile number is required'
            ]);
            return;
        }

        // Validate 10-digit mobile number
        if (!preg_match('/^\d{10}$/', $mobile_number)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid mobile number format. Please enter 10 digits.'
            ]);
            return;
        }

        // Get user details
        $user = $this->User_model->get_user_by_number($mobile_number);

        if (empty($user)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'User not available. Please recharge.',
                'code' => 'USER_NOT_FOUND'
            ]);
            return;
        }

        // Check if user is active
        if ($user['user_status'] !== 'ACTIVE') {
            echo json_encode([
                'status' => 'error',
                'message' => 'User is inactive. Please recharge your account.',
                'code' => 'USER_INACTIVE'
            ]);
            return;
        }

        // Check plan expiry
        $current_date = date('Y-m-d H:i:s');

        if (
            empty($user['user_planexpiry']) ||
            $user['user_planexpiry'] == '0000-00-00 00:00:00' ||
            $user['user_planexpiry'] == null
        ) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Plan not found. Please recharge your account.',
                'code' => 'PLAN_NOT_FOUND'
            ]);
            return;
        }

        if (strtotime($user['user_planexpiry']) < strtotime($current_date)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Your plan has expired. Please recharge your account.',
                'code' => 'PLAN_EXPIRED'
            ]);
            return;
        }

        // Resend OTP
        $otp_result = $this->sendOtp($mobile_number);

        if ($otp_result['status'] === 'success') {
            echo json_encode([
                'status' => 'success',
                'message' => 'OTP resent successfully',
                'data' => [
                    'mobile_number' => $mobile_number,
                    'sent_at' => date('Y-m-d H:i:s')
                ]
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to resend OTP. Please try again.',
                'error' => isset($otp_result['error']) ? $otp_result['error'] : ''
            ]);
        }
    }

    /**
     * Verify OTP for old subscriber
     * Validates OTP and updates user token on successful verification
     */
    public function verifyOtpForOldSubscriber()
    {
        // Set JSON response header
        header('Content-Type: application/json');

        // Get JSON input
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);

        $mobile_number = isset($data['mobile_number']) ? trim($data['mobile_number']) : '';
        $otp = isset($data['otp']) ? trim($data['otp']) : '';

        // Validate inputs
        if (empty($mobile_number)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Mobile number is required'
            ]);
            return;
        }

        if (empty($otp)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'OTP is required'
            ]);
            return;
        }

        // Validate mobile number format
        if (!preg_match('/^\d{10}$/', $mobile_number)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid mobile number format. Please enter 10 digits.'
            ]);
            return;
        }

        // Validate OTP format
        if (!preg_match('/^\d{6}$/', $otp)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Invalid OTP format. Please enter 6 digits.'
            ]);
            return;
        }

        // Get user details
        $user = $this->User_model->get_user_by_number($mobile_number);

        if (empty($user)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'User not found',
                'code' => 'USER_NOT_FOUND'
            ]);
            return;
        }

        // Verify OTP from database
        $verify_result = $this->User_model->verify_otp($mobile_number, $otp);

        if ($verify_result['status'] === 'error') {
            echo json_encode([
                'status' => 'error',
                'message' => $verify_result['message'],
                'code' => 'INVALID_OTP'
            ]);
            return;
        }

        // Generate new user token
        $newToken = $this->User_model->generate_user_token();

        // Update user token
        $isUpdated = $this->User_model->update_user_token($mobile_number, $newToken);

        if ($isUpdated) {
            $res = [
                'userToken' => $newToken,
                'userNumber' => $mobile_number,
                'userUid' => $user['user_uid'],
                'isVerified' => true,
                'verificationTime' => date('Y-m-d H:i:s'),
                'expiryTime' => date('Y-m-d H:i:s', strtotime('+1 year'))
            ];

            echo json_encode([
                'status' => 'success',
                'message' => 'OTP verified successfully',
                'data' => $res
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to update user token. Please try again.'
            ]);
        }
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
