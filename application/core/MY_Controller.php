<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->output->set_header('X-Content-Type-Options: nosniff');
        $this->output->set_header('X-Frame-Options: SAMEORIGIN');
        $this->output->set_header('Referrer-Policy: strict-origin-when-cross-origin');
    }
}

/** Base class for the public website. */
class Public_Controller extends MY_Controller
{
    protected function render($page, array $data = array(), $meta_key = NULL, array $meta = array())
    {
        $seo = $this->Data_model->page_meta($meta_key === NULL ? $page : $meta_key);
        $defaults = array(
            'title'       => $seo && $seo->meta_title ? $seo->meta_title : '',
            'keywords'    => $seo ? $seo->meta_key : '',
            'description' => $seo ? $seo->meta_description : '',
        );
        foreach ($defaults as $key => $value) {
            if (empty($meta[$key])) {
                $meta[$key] = $value;
            }
        }
        if (empty($meta['title'])) {
            $meta['title'] = (isset($data['heading']) ? $data['heading'].' | ' : '').setting('site_name', 'Banno Technologies');
        }
        $data['page'] = $page;
        $data['meta'] = $meta;
        $data['nav_services'] = $this->Data_model->services();
        $this->load->view('home', $data);
    }
}

/** Base class for every admin screen: requires a logged-in, active admin. */
class Admin_Controller extends MY_Controller
{
    protected $admin;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Login_model');
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate');

        if ( ! $this->session->userdata('admin_login') && ! $this->Login_model->restoreRemembered()) {
            redirect('admin_login');
        }
        $this->admin = $this->Login_model->activeAdmin($this->session->userdata('admin_id'));
        $stamp = $this->session->userdata('admin_stamp');
        if ( ! $this->admin || ($stamp && ! hash_equals($this->Login_model->stamp($this->admin->password), $stamp))) {
            $this->session->sess_destroy();
            redirect('admin_login');
        }

        $needed = admin_permission_for($this->router->fetch_method(), $this->uri->rsegment(3));
        if ( ! admin_can($this->admin, $needed)) {
            show_error('You do not have permission to open this section. <a href="'.base_url('admin/dashboard').'">Back to dashboard</a>', 403, 'Access denied');
        }
    }

    protected function adminView($view, array $data = array())
    {
        $data['page_name'] = $view;
        $data['admin'] = $this->admin;
        $data['new_inquiries'] = admin_can($this->admin, 'inquiries') ? $this->Data_model->count_new_enquiries() : 0;
        $this->load->view('admin/index', $data);
    }

    protected function require_post()
    {
        if ($this->input->method() !== 'post') {
            show_error('This action must be submitted from a form.', 405);
        }
    }

    protected function done($ok, $message, $to)
    {
        $this->session->set_flashdata($ok ? 'success' : 'error', $message);
        redirect($to);
    }
}
