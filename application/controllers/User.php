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
                    'user_uid' => $user['user_uid'],
                    'req_id' => $otp_result['reqId']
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
     * Send OTP to mobile number using MSG91 Widget API
     * Note: Widget API generates OTP automatically on MSG91's side
     * 
     * @param string $mobile_number - User's mobile number
     * @return array - ['status' => 'success/error', 'message' => '', 'reqId' => '']
     */
    private function sendOtp($mobile_number)
    {
        try {
            // MSG91 Widget Configuration
            $msg91_authkey = '484058ANXF0eQKeC6947fef8P1';
            $msg91_widget_id = '356c756e306f353634343331';

            $api_url = 'https://api.msg91.com/api/v5/widget/sendOtp';

            $curl = curl_init();

            curl_setopt_array($curl, [
                CURLOPT_URL => $api_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode([
                    'identifier' => '91' . $mobile_number,  // Add country code prefix
                    'widgetId' => $msg91_widget_id

                ]),
                CURLOPT_HTTPHEADER => [
                    'authkey: ' . $msg91_authkey,
                    'content-type: application/json'
                ],
            ]);

            $response = curl_exec($curl);
            $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $err = curl_error($curl);
            curl_close($curl);

            // Log the response for debugging
            log_message('info', 'MSG91 Widget SendOTP Response for ' . $mobile_number . ': ' . $response);

            if ($err) {
                log_message('error', 'MSG91 cURL Error: ' . $err);
                return [
                    'status' => 'error',
                    'message' => 'Failed to send OTP via SMS',
                    'error' => $err
                ];
            }


            $result = json_decode($response, true);

            // Check MSG91 response and get reqId
            if ($http_code == 200 && isset($result['type']) && $result['type'] == 'success') {
                $req_id = isset($result['message']) ? $result['message'] : null;

                if (!$req_id) {
                    log_message('error', 'MSG91 Widget API: reqId not found in response');
                    return [
                        'status' => 'error',
                        'message' => 'Failed to get OTP request ID'
                    ];
                }

                // Store reqId in database for future verification
                $this->User_model->store_otp_reqid($mobile_number, $req_id);

                log_message('info', 'OTP sent successfully to ' . $mobile_number . ' with reqId: ' . $req_id);

                return [
                    'status' => 'success',
                    'message' => 'OTP sent successfully',
                    'reqId' => $req_id,
                    'data' => [
                        'mobile_number' => $mobile_number,
                        'sent_at' => date('Y-m-d H:i:s'),
                        'req_id' => $req_id
                    ]
                ];
            } else {
                $error_message = isset($result['message']) ? $result['message'] : 'Unknown error';
                log_message('error', 'MSG91 Widget API failed: ' . $error_message);

                return [
                    'status' => 'error',
                    'message' => 'Failed to send OTP via SMS',
                    'error' => $error_message
                ];
            }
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
     * Retry OTP using MSG91 Widget API
     * 
     * @param string $mobile_number - User's mobile number
     * @param string $req_id - Request ID from send OTP response
     * @return array - ['status' => 'success/error', 'message' => '']
     */
    private function retryOtp($mobile_number, $req_id)
    {
        try {
            // MSG91 Widget Configuration
            $msg91_authkey = '484058ANXF0eQKeC6947fef8P1';
            $msg91_widget_id = '356c756e306f353634343331';

            $api_url = 'https://api.msg91.com/api/v5/widget/retryOtp';

            $curl = curl_init();

            curl_setopt_array($curl, [
                CURLOPT_URL => $api_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode([
                    'widgetId' => $msg91_widget_id,
                    'reqId' => $req_id
                ]),
                CURLOPT_HTTPHEADER => [
                    'authkey: ' . $msg91_authkey,
                    'content-type: application/json'
                ],
            ]);

            $response = curl_exec($curl);
            $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $err = curl_error($curl);
            curl_close($curl);

            // Log the response for debugging
            log_message('info', 'MSG91 Widget RetryOTP Response for ' . $mobile_number . ': ' . $response);

            if ($err) {
                log_message('error', 'MSG91 cURL Error: ' . $err);
                return [
                    'status' => 'error',
                    'message' => 'Failed to retry OTP via SMS',
                    'error' => $err
                ];
            }

            $result = json_decode($response, true);

            // Check MSG91 response
            if ($http_code == 200 && isset($result['type']) && $result['type'] == 'success') {
                log_message('info', 'OTP retried successfully for ' . $mobile_number);

                return [
                    'status' => 'success',
                    'message' => 'OTP retried successfully',
                    'data' => [
                        'mobile_number' => $mobile_number,
                        'retried_at' => date('Y-m-d H:i:s'),
                        'req_id' => $req_id
                    ]
                ];
            } else {
                $error_message = isset($result['message']) ? $result['message'] : 'Unknown error';
                log_message('error', 'MSG91 Widget RetryOTP API failed: ' . $error_message);

                return [
                    'status' => 'error',
                    'message' => 'Failed to retry OTP via SMS',
                    'error' => $error_message
                ];
            }
        } catch (Exception $e) {
            log_message('error', 'OTP retry failed for ' . $mobile_number . ': ' . $e->getMessage());

            return [
                'status' => 'error',
                'message' => 'Failed to retry OTP',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Verify OTP using MSG91 Widget API
     * 
     * @param string $mobile_number - User's mobile number
     * @param string $req_id - Request ID from send OTP response
     * @param string $otp - OTP entered by user
     * @return array - ['status' => 'success/error', 'message' => '']
     */
    private function verifyOtpWithMsg91($mobile_number, $req_id, $otp)
    {
        try {
            // MSG91 Widget Configuration
            $msg91_authkey = '484058ANXF0eQKeC6947fef8P1';
            $msg91_widget_id = '356c756e306f353634343331';

            $api_url = 'https://api.msg91.com/api/v5/widget/verifyOtp';

            $curl = curl_init();

            curl_setopt_array($curl, [
                CURLOPT_URL => $api_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode([
                    'widgetId' => $msg91_widget_id,
                    'reqId' => $req_id,
                    'otp' => $otp
                ]),
                CURLOPT_HTTPHEADER => [
                    'authkey: ' . $msg91_authkey,
                    'content-type: application/json'
                ],
            ]);

            $response = curl_exec($curl);
            $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            $err = curl_error($curl);
            curl_close($curl);

            // Log the response for debugging
            log_message('info', 'MSG91 Widget VerifyOTP Response for ' . $mobile_number . ': ' . $response);

            if ($err) {
                log_message('error', 'MSG91 cURL Error: ' . $err);
                return [
                    'status' => 'error',
                    'message' => 'Failed to verify OTP',
                    'error' => $err
                ];
            }

            $result = json_decode($response, true);

            // Check MSG91 response
            if ($http_code == 200 && isset($result['type']) && $result['type'] == 'success') {
                log_message('info', 'OTP verified successfully for ' . $mobile_number);

                // Clear reqId from database after successful verification
                $this->User_model->clear_otp_reqid($mobile_number);

                return [
                    'status' => 'success',
                    'message' => 'OTP verified successfully'
                ];
            } else {
                $error_message = isset($result['message']) ? $result['message'] : 'Invalid or expired OTP';
                log_message('error', 'MSG91 Widget VerifyOTP API failed: ' . $error_message);

                return [
                    'status' => 'error',
                    'message' => $error_message
                ];
            }
        } catch (Exception $e) {
            log_message('error', 'OTP verification failed for ' . $mobile_number . ': ' . $e->getMessage());

            return [
                'status' => 'error',
                'message' => 'Failed to verify OTP',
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

        // Get stored reqId from database
        $req_id = $this->User_model->get_otp_reqid($mobile_number);

        if (empty($req_id)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'No OTP request found. Please send OTP first.',
                'code' => 'NO_REQID'
            ]);
            return;
        }

        // Retry OTP using MSG91 Widget API
        $retry_result = $this->retryOtp($mobile_number, $req_id);

        if ($retry_result['status'] === 'success') {
            echo json_encode([
                'status' => 'success',
                'message' => 'OTP resent successfully',
                'data' => [
                    'mobile_number' => $mobile_number,
                    'sent_at' => date('Y-m-d H:i:s'),
                    'req_id' => $req_id
                ]
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Failed to resend OTP. Please try again.',
                'error' => isset($retry_result['error']) ? $retry_result['error'] : ''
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

        // Get stored reqId from database
        $req_id = $this->User_model->get_otp_reqid($mobile_number);

        if (empty($req_id)) {
            echo json_encode([
                'status' => 'error',
                'message' => 'No OTP request found. Please send OTP first.',
                'code' => 'NO_REQID'
            ]);
            return;
        }

        // Verify OTP using MSG91 Widget API
        $verify_result = $this->verifyOtpWithMsg91($mobile_number, $req_id, $otp);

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
