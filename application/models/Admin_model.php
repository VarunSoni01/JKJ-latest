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
        $query = $this->db->get('campaigns');
        return $query->result_array();
    }
}
