<?php


class Admin_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public function insertCampaignImages($imagesData)
    {
        if (empty($imagesData)) {
            return false;
        }

        return $this->db->insert_batch('campaign_images', $imagesData);
    }

    public function insertCampaign($campaignData)
    {

        $this->db->insert('campaigns', $campaignData);

        if ($this->db->affected_rows() > 0) {
            return array(
                'campaign_id' => $this->db->insert_id(),
                'campaign_uid' => $campaignData['campaign_uid']
            );
        } else {
            return false;
        }
    }

    public function get_all_campaigns()
    {
        $this->db->select('campaign_uid as campaign_id, campaign_name, campaign_thumbnail, campaign_addedon');
        $this->db->order_by('campaign_addedon', 'DESC');
        $query = $this->db->get('campaigns');
        return $query->result_array();
    }

    public function get_campaign_images($campaign_id)
    {
        // First get the campaign's internal ID from campaign_uid
        $this->db->select('idcampaign');
        $this->db->where('campaign_uid', $campaign_id);
        $campaign = $this->db->get('campaigns')->row_array();

        if (empty($campaign)) {
            return array();
        }

        // Fetch images for this campaign
        $this->db->select('campaign_image_uid as image_id, campaign_image_url as image_path, campaign_image_position as position, campaign_image_status as status, campaign_image_addedon as uploaded_on');
        $this->db->where('campaign_idcampaign', $campaign['idcampaign']);
        $this->db->order_by('position', 'ASC');
        $query = $this->db->get('campaign_images');

        return $query->result_array();
    }

    public function deleteCampaignImage($campaignImageUid)
    {
        $this->db->where('campaign_image_uid', $campaignImageUid);
        $this->db->delete('campaign_images');

        return $this->db->affected_rows() > 0;
    }

    public function updateCampaignImageStatus($campaignImageUid, $status)
    {
        $data = array(
            'campaign_image_status' => $status
        );

        $this->db->where('campaign_image_uid', $campaignImageUid);
        $this->db->update('campaign_images', $data);

        return $this->db->affected_rows() > 0;
    }


    public function get_all_users()
    {


        $this->db->select('user_uid as user_id,
                                user_number as mobile_number,
                                user_status as status,
                                user_planexpiry as plan_expiry,
                                user_addedon as added_on');
        $this->db->order_by('added_on', 'DESC');
        $query = $this->db->get('user');
        return $query->result_array();
    }

    public function updateUserStatus($user_uid, $status)
    {
        $data = array(
            'user_status' => $status
        );

        $this->db->where('user_uid', $user_uid);
        $this->db->update('user', $data);

        return $this->db->affected_rows() > 0;
    }

    public function deleteUser($user_uid)
    {
        $this->db->where('user_uid', $user_uid);
        $this->db->delete('user');

        return $this->db->affected_rows() > 0;
    }

    public function userExists($mobile_number)
    {
        $this->db->where('user_number', $mobile_number);
        $query = $this->db->get('user');
        return $query->num_rows() > 0;
    }

    public function addUser($mobile_number)
    {
        // Generate unique UID
        $user_uid = uniqid('user_', true);

        $data = array(
            'user_uid' => $user_uid,
            'user_number' => $mobile_number,
            'user_status' => 'ACTIVE',
            'user_planexpiry' => null,
            'user_addedon' => date('Y-m-d H:i:s')
        );

        $this->db->insert('user', $data);
        return $this->db->affected_rows() > 0;
    }

    public function delete_campaign($campaign_uid)
    {
        // Start transaction
        $this->db->trans_start();

        // First get the campaign's internal ID
        $this->db->select('idcampaign');
        $this->db->where('campaign_uid', $campaign_uid);
        $campaign = $this->db->get('campaigns')->row_array();

        if (!empty($campaign)) {
            $campaign_id = $campaign['idcampaign'];

            // Delete campaign images first (foreign key constraint)
            $this->db->where('campaign_idcampaign', $campaign_id);
            $this->db->delete('campaign_images');

            // Delete campaign
            $this->db->where('campaign_uid', $campaign_uid);
            $this->db->delete('campaigns');
        }

        // Complete transaction
        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    public function getPayments($search = '', $status = '', $plan = '', $limit = 20, $offset = 0)
    {
        try {
            // Build query
            $this->db->select('*');
            $this->db->from('phonepe_transactions');

            // Apply search filter
            if (!empty($search)) {
                // Replace underscores with spaces for better search matching
                $search_term = str_replace('_', ' ', $search);

                $this->db->group_start();
                $this->db->like('user_number', $search);
                $this->db->or_like('merchant_order_id', $search);
                $this->db->or_like('phonepe_txn_id', $search);
                $this->db->or_like('username', $search);
                $this->db->or_like('plan_id', $search);
                // Also search with space-replaced version
                if ($search_term !== $search) {
                    $this->db->or_like('plan_id', $search_term);
                }
                $this->db->group_end();
            }

            // Apply status filter
            if (!empty($status) && $status !== 'all') {
                $this->db->where('status', $status);
            }

            // Apply plan filter
            if (!empty($plan) && $plan !== 'all') {
                $this->db->where('plan_id', $plan);
            }

            // Get total count for pagination
            $total_query = clone $this->db;
            $total = $total_query->count_all_results('', FALSE);

            // Apply pagination
            $this->db->order_by('created_at', 'DESC');
            $this->db->limit($limit, $offset);

            // Execute query
            $query = $this->db->get();

            if (!$query) {
                log_message('error', 'Database query failed in getPayments');
                return false;
            }

            $payments = $query->result_array();

            return array(
                'payments' => $payments,
                'total' => $total
            );
        } catch (Exception $e) {
            log_message('error', 'Error in getPayments model: ' . $e->getMessage());
            return false;
        }
    }
}
