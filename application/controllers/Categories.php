<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Categories extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }
        $this->load->model('Category_model');
    }

    public function index() {
        $this->load->view('categories/index'); // empty view for now
    }
    public function list() {
        $rows = $this->Category_model->all();
        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode(['data' => $rows]));
    }  
    
    public function store() {
        // server-side rules
        $this->form_validation->set_rules('name', 'Name', 'required|min_length[2]');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[0,1]');
    
        if ($this->form_validation->run() === FALSE) {
            return $this->output
                ->set_content_type('application/json')
                ->set_status_header(422)
                ->set_output(json_encode([
                    'ok' => false,
                    'errors' => $this->form_validation->error_array()
                ]));
        }
    
        $ok = $this->Category_model->create([
            'name'   => $this->input->post('name', TRUE),
            'status' => (int)$this->input->post('status', TRUE)
        ]);
    
        return $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['ok' => (bool)$ok]));
    }
    public function toggle($id) {
        if (!ctype_digit((string)$id)) {
            return $this->output->set_content_type('application/json')
                ->set_status_header(400)
                ->set_output(json_encode(['ok'=>false,'msg'=>'Bad id']));
        }
    
        $row = $this->Category_model->find($id);
        if (!$row) {
            return $this->output->set_content_type('application/json')
                ->set_status_header(404)
                ->set_output(json_encode(['ok'=>false,'msg'=>'Not found']));
        }
    
        $new = $row['status'] ? 0 : 1;
        $this->Category_model->update($id, ['status' => $new]);
    
        return $this->output->set_content_type('application/json')
            ->set_output(json_encode(['ok'=>true,'status'=>$new]));
    }
    
    public function show($id) {
        if (!ctype_digit((string)$id)) return $this->_bad();
        $row = $this->Category_model->find($id);
        if (!$row) return $this->_notfound();
        return $this->output->set_content_type('application/json')
                            ->set_output(json_encode(['ok'=>true,'data'=>$row]));
    }
    
    public function update($id) {
        if (!ctype_digit((string)$id)) return $this->_bad();
    
        $this->form_validation->set_rules('name','Name','required|min_length[2]');
        $this->form_validation->set_rules('status','Status','required|in_list[0,1]');
    
        if ($this->form_validation->run() === FALSE) {
            return $this->output->set_content_type('application/json')
                                ->set_status_header(422)
                                ->set_output(json_encode(['ok'=>false,'errors'=>$this->form_validation->error_array()]));
        }
    
        $ok = $this->Category_model->update($id, [
            'name'   => $this->input->post('name', TRUE),
            'status' => (int)$this->input->post('status', TRUE)
        ]);
    
        return $this->output->set_content_type('application/json')
                            ->set_output(json_encode(['ok'=>(bool)$ok]));
    }
    
    public function delete($id) {
        if (!ctype_digit((string)$id)) return $this->_bad();
        $row = $this->Category_model->find($id);
        if (!$row) return $this->_notfound();
        $ok = $this->Category_model->delete($id);
        return $this->output->set_content_type('application/json')
                            ->set_output(json_encode(['ok'=>(bool)$ok]));
    }
    
    /* helpers (drop these at bottom of class) */
    private function _bad() {
        return $this->output->set_content_type('application/json')
                            ->set_status_header(400)
                            ->set_output(json_encode(['ok'=>false,'msg'=>'Bad request']));
    }
    private function _notfound() {
        return $this->output->set_content_type('application/json')
                            ->set_status_header(404)
                            ->set_output(json_encode(['ok'=>false,'msg'=>'Not found']));
    }
    







}