<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Phonepe_model extends CI_Model
{
    protected $table = 'phonepe_transactions';

    public function __construct()
    {
        parent::__construct();
        // Ensure table exists (simple schema)
        $this->create_table_if_not_exists();
    }

    protected function create_table_if_not_exists()
    {
        $schema = "CREATE TABLE IF NOT EXISTS `" . $this->table . "` (
            `id` INT(11) NOT NULL AUTO_INCREMENT,
            `merchant_order_id` VARCHAR(128) NOT NULL,
            `amount` BIGINT(20) NOT NULL,
            `status` VARCHAR(64) DEFAULT 'created',
            `payload` TEXT,
            `response` TEXT,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_order` (`merchant_order_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

        $this->db->query($schema);
    }

    public function insert_transaction($merchantOrderId, $amount, $payload = array())
    {
        $data = array(
            'merchant_order_id' => $merchantOrderId,
            'amount' => $amount,
            'payload' => json_encode($payload)
        );
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update_transaction_status($merchantOrderId, $status, $response = array())
    {
        $this->db->where('merchant_order_id', $merchantOrderId);
        $this->db->update($this->table, array('status' => $status, 'response' => json_encode($response)));
        return $this->db->affected_rows();
    }

    public function get_transaction_by_orderid($merchantOrderId)
    {
        $q = $this->db->get_where($this->table, array('merchant_order_id' => $merchantOrderId));
        return $q->row_array();
    }
}
