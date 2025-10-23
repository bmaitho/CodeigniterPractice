<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Posts extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('user_id')) redirect('auth/login');
        $this->load->model(['Post_model','Category_model']);
        $this->load->helper(['form','url']);
        $this->load->library('form_validation');
    }

    public function index() {
        $this->load->view('posts/index'); // DataTable shell
    }

    public function list() {
        $rows = $this->Post_model->all();
        $this->output->set_content_type('application/json')
                     ->set_output(json_encode(['data'=>$rows]));
    }

    public function create_form() { // returns modal form HTML (categories dropdown)
        $data['categories'] = $this->Category_model->all();
        $this->load->view('posts/_form', $data);
    }
    public function store() {
        // Validate
        $this->form_validation->set_rules('title','Title','required|min_length[3]');
        $this->form_validation->set_rules('category_id','Category','required|integer');
        $this->form_validation->set_rules('body','Body','required|min_length[5]');
        $this->form_validation->set_rules('status','Status','required|in_list[0,1]');
    
        if ($this->form_validation->run() === FALSE) {
            return $this->output->set_content_type('application/json')
                ->set_status_header(422)
                ->set_output(json_encode(['ok'=>false,'errors'=>$this->form_validation->error_array()]));
        }
    
        // Handle image (optional)
        $image_path = null;
        if (!empty($_FILES['image']['name'])) {
            $config = [
                'upload_path'   => FCPATH.'uploads/posts',
                'allowed_types' => 'jpg|jpeg|png',
                'max_size'      => 2048,         // 2MB
                'encrypt_name'  => TRUE
            ];
            $this->load->library('upload', $config);
            if (!$this->upload->do_upload('image')) {
                return $this->output->set_content_type('application/json')
                    ->set_status_header(422)
                    ->set_output(json_encode(['ok'=>false,'errors'=>['image'=>$this->upload->display_errors('', '')]]));
            }
            $data = $this->upload->data();
            $image_path = 'uploads/posts/'.$data['file_name'];
        }
    
        $ok = $this->Post_model->create([
            'title'       => $this->input->post('title', TRUE),
            'category_id' => (int)$this->input->post('category_id', TRUE),
            'body'        => $this->input->post('body', TRUE),
            'image_path'  => $image_path,
            'status'      => (int)$this->input->post('status', TRUE)
        ]);
    
        return $this->output->set_content_type('application/json')
                            ->set_output(json_encode(['ok'=>(bool)$ok]));
    }

    public function show($id) {
        if (!ctype_digit((string)$id)) return $this->_bad();
        $row = $this->Post_model->find($id);
        if (!$row) return $this->_notfound();
        $row['categories'] = $this->Category_model->all(); // for dropdown
        // render the same form partial but prefilled
        $this->load->view('posts/_form', $row);
    }
    
    public function update($id) {
        if (!ctype_digit((string)$id)) return $this->_bad();
    
        $this->form_validation->set_rules('title','Title','required|min_length[3]');
        $this->form_validation->set_rules('category_id','Category','required|integer');
        $this->form_validation->set_rules('body','Body','required|min_length[5]');
        $this->form_validation->set_rules('status','Status','required|in_list[0,1]');
    
        if ($this->form_validation->run() === FALSE) {
            return $this->output->set_content_type('application/json')
                ->set_status_header(422)
                ->set_output(json_encode(['ok'=>false,'errors'=>$this->form_validation->error_array()]));
        }
    
        // keep old image unless a new one is uploaded
        $image_path = $this->input->post('current_image', TRUE);
    
        if (!empty($_FILES['image']['name'])) {
            $config = [
                'upload_path'   => FCPATH.'uploads/posts',
                'allowed_types' => 'jpg|jpeg|png',
                'max_size'      => 2048,
                'encrypt_name'  => TRUE
            ];
            $this->load->library('upload', $config);
            if (!$this->upload->do_upload('image')) {
                return $this->output->set_content_type('application/json')
                    ->set_status_header(422)
                    ->set_output(json_encode(['ok'=>false,'errors'=>['image'=>$this->upload->display_errors('', '')]]));
            }
            $data = $this->upload->data();
            $image_path = 'uploads/posts/'.$data['file_name'];
        }
    
        $ok = $this->Post_model->update($id, [
            'title'       => $this->input->post('title', TRUE),
            'category_id' => (int)$this->input->post('category_id', TRUE),
            'body'        => $this->input->post('body', TRUE),
            'image_path'  => $image_path,
            'status'      => (int)$this->input->post('status', TRUE)
        ]);
    
        return $this->output->set_content_type('application/json')
                            ->set_output(json_encode(['ok'=>(bool)$ok]));
    }
    
    /* helpers if not present yet */
    private function _bad(){ return $this->output->set_content_type('application/json')->set_status_header(400)->set_output(json_encode(['ok'=>false])); }
    private function _notfound(){ return $this->output->set_content_type('application/json')->set_status_header(404)->set_output(json_encode(['ok'=>false])); }
    public function delete($id){
        if (!ctype_digit((string)$id)) return $this->_bad();
        $row = $this->Post_model->find($id);
        if (!$row) return $this->_notfound();
        $ok = $this->Post_model->delete($id);
        return $this->output->set_content_type('application/json')
                            ->set_output(json_encode(['ok'=>(bool)$ok]));
    }
        
 


}
