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
            `phonepe_txn_id` VARCHAR(128) DEFAULT NULL,
            `user_number` VARCHAR(20) DEFAULT NULL,
            `user_id` VARCHAR(64) DEFAULT NULL,
            `username` VARCHAR(128) DEFAULT NULL,
            `account_type` VARCHAR(64) DEFAULT NULL,
            `plan_id` VARCHAR(64) DEFAULT NULL,
            `amount` BIGINT(20) NOT NULL,
            `status` VARCHAR(64) DEFAULT 'created',
            `instrument_url` TEXT,
            `payload` TEXT,
            `response` TEXT,
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_order` (`merchant_order_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $this->db->query($schema);
    }

    public function insert_transaction($merchantOrderId, $amount, $payload = array(), $phonepeTxnId = null, $instrumentUrl = null, $userNumber = null)
    {
        $data = array(
            'merchant_order_id'   => $merchantOrderId,
            'amount'              => $amount,
            'payload'             => json_encode($payload),
            'phonepe_txn_id'      => $phonepeTxnId,
            'instrument_url'      => $instrumentUrl,
            'user_number'         => isset($payload['user_number']) ? $payload['user_number'] : $userNumber,
            'user_id'             => isset($payload['user_id']) ? $payload['user_id'] : null,
            'username'            => isset($payload['username']) ? $payload['username'] : null,
            'account_type'        => isset($payload['account_type']) ? $payload['account_type'] : null,
            'plan_id'             => isset($payload['plan_id']) ? $payload['plan_id'] : null
        );
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update_transaction_status($merchantOrderId, $status, $response = array(), $phonepeTxnId = null, $instrumentUrl = null, $userNumber = null)
    {
        $update = array('status' => $status, 'response' => json_encode($response));
        if ($phonepeTxnId !== null) $update['phonepe_txn_id'] = $phonepeTxnId;
        if ($instrumentUrl !== null) $update['instrument_url'] = $instrumentUrl;
        if ($userNumber !== null) $update['user_number'] = $userNumber;
        $this->db->where('merchant_order_id', $merchantOrderId);
        $this->db->update($this->table, $update);
        return $this->db->affected_rows();
    }

    public function set_api_response($merchantOrderId, $response = array())
    {
        $this->db->where('merchant_order_id', $merchantOrderId);
        $this->db->update($this->table, array('response' => json_encode($response)));
        return $this->db->affected_rows();
    }

    public function get_transaction_by_orderid($merchantOrderId)
    {
        $q = $this->db->get_where($this->table, array('merchant_order_id' => $merchantOrderId));
        return $q->row_array();
    }
}
