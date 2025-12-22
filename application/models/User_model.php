<?php


class User_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Check if user exists by phone number
     */
    public function user_exists($user_number)
    {
        $query = $this->db->get_where('user', array('user_number' => $user_number));
        return $query->num_rows() > 0;
    }

    /**
     * Get user by phone number
     */
    public function get_user_by_number($user_number)
    {
        $query = $this->db->get_where('user', array('user_number' => $user_number));
        return $query->row_array();
    }

    /**
     * Create new user with plan
     */
    public function create_user_with_plan($user_number, $plan_expiry_date)
    {
        $user_uid = $this->generate_user_uid();

        $data = array(
            'user_uid' => $user_uid,
            'user_number' => $user_number,
            'user_status' => 'ACTIVE',
            'user_planexpiry' => $plan_expiry_date,
            'user_addedby' => 'SELF',
            'user_modifiedby' => 'SELF'
        );

        return $this->db->insert('user', $data);
    }

    /**
     * Update user plan expiry (extend by 1 year from current expiry or today)
     */
    public function extend_user_plan($user_number)
    {
        $user = $this->get_user_by_number($user_number);

        if ($user) {
            // Calculate new expiry date
            $current_expiry = $user['user_planexpiry'];

            // If current expiry is in the future, extend from that date, otherwise from today
            if ($current_expiry && strtotime($current_expiry) > time()) {
                $new_expiry = date('Y-m-d H:i:s', strtotime($current_expiry . ' +1 year'));
            } else {
                $new_expiry = date('Y-m-d H:i:s', strtotime('+1 year'));
            }

            $new_expiry = date('Y-m-d H:i:s', strtotime($current_expiry . ' +1 year'));

            $data = array(
                'user_status' => 'ACTIVE',
                'user_planexpiry' => $new_expiry,
                'user_modifiedby' => 'SELF'
            );

            $this->db->where('user_number', $user_number);
            return $this->db->update('user', $data);
        }

        return false;
    }

    /**
     * Generate unique user UID
     */
    private function generate_user_uid()
    {
        do {
            $uid = 'USR_' . strtoupper(bin2hex(random_bytes(8)));
            $query = $this->db->get_where('user', array('user_uid' => $uid));
        } while ($query->num_rows() > 0);

        return $uid;
    }

    /**
     * Generate unique user token
     */
    public function generate_user_token()
    {
        do {
            $token = bin2hex(random_bytes(32)); // 64 character token
            $query = $this->db->get_where('user', array('user_token' => $token));
        } while ($query->num_rows() > 0);

        return $token;
    }

    public function update_user_token($user_number, $token)
    {
        $data = array(
            'user_token' => $token,
            'user_modifiedby' => 'SELF',
            'user_status' => 'ACTIVE'
        );

        $this->db->where('user_number', $user_number);
        return $this->db->update('user', $data);
    }

    public function insert_usertoken_entry($token, $user_number)
    {
        $expiry_time = date('Y-m-d H:i:s', strtotime('+1 day'));

        $data = array(
            'usertoken_uid' => $token,
            'usertoken_mobilenumber' => $user_number,
            'usertoken_used' => 'FALSE',
            'usertoken_expirytime' => $expiry_time
        );

        return $this->db->insert('usertoken', $data);
    }

    public function check_valid_user($user_number, $user_token)
    {
        $this->db->where('user_token', $user_token);
        $this->db->where('user_number', $user_number);
        $this->db->where('user_status', 'ACTIVE');
        $this->db->group_start();
        $this->db->where('user_planexpiry IS NULL', null, false);
        $this->db->or_where('user_planexpiry >=', date('Y-m-d H:i:s'));
        $this->db->or_where('user_planexpiry', '0000-00-00 00:00:00');
        $this->db->group_end();


        $query = $this->db->get('user');

        return $query->num_rows() > 0;
    }

    /**
     * Get all campaigns
     * Returns: campaign_uid, campaign_name, campaign_thumbnail
     */
    public function get_all_campaigns()
    {
        $this->db->select('campaign_uid, campaign_name, campaign_thumbnail');
        $this->db->order_by('campaign_addedon', 'DESC');
        $query = $this->db->get('campaign');
        return $query->result_array();
    }

    /**
     * Get all images for a specific campaign
     * Returns: campaign_image_uid, campaign_image_url, campaign_image_position
     * @param string $campaign_uid - The unique identifier of the campaign
     */
    public function get_campaign_images($campaign_uid)
    {
        $this->db->select('ci.campaign_image_uid, ci.campaign_image_url, ci.campaign_image_position');
        $this->db->from('campaign_image ci');
        $this->db->join('campaign c', 'c.idcampaign = ci.campaign_idcampaign');
        $this->db->where('c.campaign_uid', $campaign_uid);
        $this->db->where('ci.campaign_image_status', 'ACTIVE');
        $this->db->order_by('ci.campaign_image_position', 'ASC');
        $query = $this->db->get();
        return $query->result_array();
    }

    /**
     * Store OTP reqId from MSG91 Widget API
     * 
     * @param string $mobile_number - User's mobile number
     * @param string $req_id - Request ID from MSG91 widget API
     * @return bool - Success or failure
     */
    public function store_otp_reqid($mobile_number, $req_id)
    {
        $data = [
            'user_otp_reqid' => $req_id,
            'user_otpexpiry' => date('Y-m-d H:i:s', strtotime('+10 minutes')),
        ];

        $this->db->where('user_number', $mobile_number);
        $this->db->update('user', $data);

        return true;
    }

    /**
     * Get OTP reqId for a mobile number
     * 
     * @param string $mobile_number - User's mobile number
     * @return string|null - Request ID or null if not found/expired
     */
    public function get_otp_reqid($mobile_number)
    {
        $this->db->select('user_otp_reqid, user_otpexpiry');
        $this->db->where('user_number', $mobile_number);
        $query = $this->db->get('user');

        if ($query->num_rows() > 0) {
            $row = $query->row();

            // Check if reqId exists and not expired
            if (!empty($row->user_otp_reqid) && strtotime($row->user_otpexpiry) > time()) {
                return $row->user_otp_reqid;
            }
        }

        return null;
    }

    /**
     * Clear OTP reqId after successful verification
     * 
     * @param string $mobile_number - User's mobile number
     * @return bool - Success or failure
     */
    public function clear_otp_reqid($mobile_number)
    {
        $data = [
            'user_otp_reqid' => null,
            'user_otpexpiry' => null
        ];

        $this->db->where('user_number', $mobile_number);
        $this->db->update('user', $data);

        return true;
    }

    /**
     * Store OTP in database for verification (Legacy - kept for backwards compatibility)
     * 
     * @param string $mobile_number - User's mobile number
     * @param string $otp - The OTP code
     * @param int $expiry_minutes - OTP validity in minutes (default 5)
     * @return bool - Success or failure
     */
    public function store_otp($mobile_number, $otp, $expiry_minutes = 5)
    {

        // Insert new OTP
        $data = [
            'user_otp' => $otp,
            'user_otpexpiry' => date('Y-m-d H:i:s', strtotime("+{$expiry_minutes} minutes")),
        ];

        $this->db->where('user_number', $mobile_number);
        $this->db->update('user', $data);

        return true;
    }

    /**
     * Verify OTP for a mobile number
     * 
     * @param string $mobile_number - User's mobile number
     * @param string $otp - The OTP to verify
     * @return array - ['status' => 'success/error', 'message' => '']
     */
    public function verify_otp($mobile_number, $otp)
    {
        $this->db->where('user_number', $mobile_number);
        $query = $this->db->get('user');

        if ($query->num_rows() > 0) {
            // Mark OTP as verified

            if (strtotime($query->row()->user_otpexpiry) < time() || $query->row()->user_otp !== $otp) {
                return [
                    'status' => 'error',
                    'message' => 'Invalid or expired OTP'
                ];
            }

            $this->db->where('user_number', $mobile_number);
            $this->db->update('user', ['user_otp' => NULL, 'user_otpexpiry' => NULL]);
            return [
                'status' => 'success',
                'message' => 'OTP verified successfully'
            ];
        } else {
            return [
                'status' => 'error',
                'message' => 'User not found'
            ];
        }
    }
}
