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
}
