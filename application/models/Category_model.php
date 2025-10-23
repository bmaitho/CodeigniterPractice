<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model {
    private $table = 'categories';

    public function all() {
        return $this->db->order_by('id','DESC')->get($this->table)->result_array();
    }

    public function create($data) {
        return $this->db->insert($this->table, $data);
    }

    public function find($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row_array();
    }

    public function update($id, $data) {
        return $this->db->where('id',$id)->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->delete($this->table, ['id'=>$id]);
    }

    public function toggle($id) {
        $row = $this->find($id);
        if(!$row) return false;
        $new = $row['status'] ? 0 : 1;
        return $this->db->where('id',$id)->update($this->table, ['status'=>$new]);
    }
}
