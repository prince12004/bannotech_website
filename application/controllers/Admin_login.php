<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_login extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Login_model');
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate');
    }

    public function index()
    {
        if (($this->session->userdata('admin_login') && $this->Login_model->activeAdmin($this->session->userdata('admin_id')))
            || $this->Login_model->restoreRemembered()) {
            redirect('admin/dashboard');
        }
        $this->load->view('admin/login');
    }

    public function login()
    {
        if ($this->input->method() !== 'post') {
            redirect('admin_login');
        }
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[255]');
        $this->form_validation->set_rules('password', 'Password', 'required|max_length[72]');

        $email = trim((string) $this->input->post('email'));
        if ( ! $this->form_validation->run()) {
            $error = trim(strip_tags(validation_errors()));
        } elseif ($this->Login_model->isLocked($email, $this->input->ip_address())) {
            $error = 'Too many failed attempts. Please try again in '.Login_model::LOCK_MINUTES.' minutes.';
        } elseif ($user = $this->Login_model->checkLogin($email, (string) $this->input->post('password'))) {
            if ($this->input->post('remember')) {
                $this->Login_model->remember($user->id);
            }
            redirect('admin/dashboard');
        } else {
            $error = 'Invalid Email or Password';
        }
        $this->session->set_flashdata('error', $error);
        redirect('admin_login');
    }

    public function logout()
    {
        if ($this->input->method() === 'post') {
            $this->Login_model->forget($this->session->userdata('admin_id'));
            $this->session->sess_destroy();
        }
        redirect('admin_login');
    }
}
