<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function register() {
        $this->form_validation->set_rules('name','Name','required|min_length[2]');
        $this->form_validation->set_rules('email','Email','required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password','Password','required|min_length[6]');

        if ($this->form_validation->run() === FALSE) {
            return $this->load->view('auth/register');
        }

        $this->load->model('User_model');
        $hash = password_hash($this->input->post('password'), PASSWORD_BCRYPT);

        $this->User_model->create([
            'name'      => $this->input->post('name', TRUE),
            'email'     => $this->input->post('email', TRUE),
            'password'  => $hash
        ]);

        $this->session->set_flashdata('success','Registration successful. Please log in.');
        redirect('auth/login');
    }

    public function login() {
        $this->form_validation->set_rules('email','Email','required|valid_email');
        $this->form_validation->set_rules('password','Password','required');

        if ($this->form_validation->run() === FALSE) {
            return $this->load->view('auth/login');
        }

        $this->load->model('User_model');
        $user = $this->User_model->find_by_email($this->input->post('email'));

        if ($user && password_verify($this->input->post('password'), $user['password'])) {
            $this->session->set_userdata(['user_id'=>$user['id'],'user_name'=>$user['name']]);
            redirect('dashboard');
        } else {
            $this->session->set_flashdata('error','Invalid credentials.');
            redirect('auth/login');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
