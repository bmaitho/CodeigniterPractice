<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
    private $table = 'users';

    // Insert new user (expects hashed password already)
    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    // Find one row by email
    public function find_by_email($email) {
        return $this->db->get_where($this->table, ['email' => $email])->row_array();
    }

    // (Optional) quick existence check
    public function email_exists($email) {
        return $this->db->where('email', $email)->count_all_results($this->table) > 0;
    }
}
