<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends Admin_Controller
{
    const STATUSES = array('new' => 'New', 'in_progress' => 'In Progress', 'resolved' => 'Resolved', 'closed' => 'Closed');

    public function __construct()
    {
        parent::__construct();
        $this->config->load('admin_resources');
        $this->load->library('image_upload');
    }

    public function index()
    {
        redirect('admin/dashboard');
    }

    public function dashboard()
    {
        $count = function ($table, $where = array()) {
            return $this->db->where(array_merge(array('status' => 1), $where))->count_all_results($table);
        };
        $stats = array(
                array('Blog Posts', $count('bloglist'), 'ri-article-line', 'admin/manage/blog'),
                array('Projects', $count('projects'), 'ri-global-line', 'admin/manage/projects'),
                array('Team Members', $count('team'), 'ri-team-line', 'admin/manage/team'),
                array('FAQs', $count('faq'), 'ri-question-line', 'admin/manage/faq'),
                array('Services', $count('services'), 'ri-service-line', 'admin/manage/services'),
                array('Inquiries', $count('contact_enquiry'), 'ri-mail-line', 'admin/inquiries'),
                array('Comments', count($this->Data_model->admin_comments()), 'ri-chat-3-line', 'admin/comments'),
                array('Subscribers', $count('newsletter_subscribers'), 'ri-notification-line', 'admin/subscribers'),
        );
        $admin = $this->admin;
        $inquiries = admin_can($admin, 'inquiries');
        $this->adminView('dashboard', array(
            'stats' => array_values(array_filter($stats, function ($stat) use ($admin) {
                return admin_url_allowed($admin, substr($stat[3], strlen('admin/')));
            })),
            'show_inquiries' => $inquiries,
            'counts' => $inquiries ? $this->Data_model->enquiry_counts() : array(),
            'recent' => $inquiries ? $this->Data_model->enquiries('', 6) : array(),
            'statuses' => self::STATUSES,
        ));
    }

    /* =============== generic content management =============== */

    private function resource($key)
    {
        $all = $this->config->item('admin_resources');
        if ( ! isset($all[$key])) {
            show_404();
        }
        return $all[$key] + array('key' => $key, 'where' => array(), 'order' => array('sort_order' => 'ASC', 'id' => 'ASC'));
    }

    private function row($res, $id)
    {
        $this->db->where($res['where']);
        if ($this->db->field_exists('status', $res['table'])) {
            $this->db->where('status', 1);
        }
        $row = $this->db->get_where($res['table'], array('id' => (int) $id))->row();
        if ( ! $row) {
            show_404();
        }
        return $row;
    }

    /** Choices for a select field. */
    private function options(array $field)
    {
        if (isset($field['options'])) {
            return $field['options'];
        }
        list($table, $where) = $field['source'];
        $label = $table === 'services' ? 'title' : 'name';
        $out = array();
        foreach ($this->db->where($where)->where('status', 1)->order_by('sort_order')->get($table)->result() as $row) {
            $out[$row->id] = $row->$label;
        }
        return $out;
    }

    public function manage($key = '')
    {
        $res = $this->resource($key);
        $this->db->where($res['where']);
        if ($this->db->field_exists('status', $res['table'])) {
            $this->db->where('status', 1);
        }
        foreach ($res['order'] as $column => $direction) {
            $this->db->order_by($column, $direction);
        }
        $rows = $this->db->get($res['table'])->result();
        $lookups = array();
        foreach ($res['columns'] as $column => $label) {
            if (isset($res['fields'][$column]) && $res['fields'][$column]['type'] === 'select') {
                $lookups[$column] = $this->options($res['fields'][$column]);
            }
        }
        $this->adminView('resource_list', array('res' => $res, 'rows' => $rows, 'lookups' => $lookups));
    }

    public function create($key = '')
    {
        $res = $this->resource($key);
        if ( ! empty($res['no_create'])) {
            show_404();
        }
        $this->form($res, NULL);
    }

    public function edit($key = '', $id = 0)
    {
        $res = $this->resource($key);
        $this->form($res, $this->row($res, $id));
    }

    private function form(array $res, $row, array $errors = array())
    {
        $options = $suggestions = array();
        foreach ($res['fields'] as $name => $field) {
            if ($field['type'] === 'select') {
                $options[$name] = $this->options($field);
            }
            if ( ! empty($field['suggest'])) {
                $list = $this->db->distinct()->select($field['suggest'].' AS v')->where('status', 1)->get($res['table'])->result();
                $suggestions[$name] = array_map(function ($r) { return $r->v; }, $list);
            }
        }
        $this->adminView('resource_form', array('res' => $res, 'row' => $row, 'errors' => $errors, 'options' => $options, 'suggestions' => $suggestions));
    }

    public function save($key = '', $id = 0)
    {
        $this->require_post();
        $res = $this->resource($key);
        $row = $id ? $this->row($res, $id) : NULL;
        if ( ! $row && ! empty($res['no_create'])) {
            show_404();
        }

        $errors = $data = $uploads = array();
        $has_rules = FALSE;
        foreach ($res['fields'] as $name => $field) {
            if ($field['type'] === 'image' || $field['type'] === 'checkbox') {
                continue;
            }
            $rules = 'trim'.(empty($field['rules']) ? '' : '|'.$field['rules']);
            if ($field['type'] === 'number') {
                $rules .= '|integer|greater_than[-1000000000]|less_than[1000000000]';
            }
            if ($field['type'] === 'email') {
                $rules .= '|valid_email';
            }
            $this->form_validation->set_rules($name, $field['label'], $rules);
            $has_rules = TRUE;
        }
        $this->form_validation->set_error_delimiters('', '');
        if ($has_rules && ! $this->form_validation->run()) {
            $errors = $this->form_validation->error_array();
        }

        foreach ($res['fields'] as $name => $field) {
            $value = trim((string) $this->input->post($name));
            switch ($field['type']) {
                case 'image':
                    if ($this->image_upload->provided($name)) {
                        if ($this->image_upload->check($name)) {
                            $uploads[$name] = $field['dir'];
                        } else {
                            $errors[$name] = $this->image_upload->error;
                        }
                    } elseif ( ! empty($field['required']) && ( ! $row || ! $row->$name)) {
                        $errors[$name] = $field['label'].' is required.';
                    } elseif ($row && empty($field['required']) && $this->input->post('remove_'.$name)) {
                        $data[$name] = NULL;
                    }
                    break;
                case 'checkbox':
                    $data[$name] = $this->input->post($name) ? 1 : 0;
                    break;
                case 'editor':
                    $data[$name] = clean_html($value);
                    if (strpos(isset($field['rules']) ? $field['rules'] : '', 'required') !== FALSE && trim(strip_tags($data[$name], '<img>')) === '') {
                        $errors[$name] = $field['label'].' is required.';
                    }
                    break;
                case 'number':
                    $data[$name] = (int) $value;
                    break;
                case 'select':
                    $choices = $this->options($field);
                    if ($value !== '' && ! array_key_exists($value, $choices)) {
                        $errors[$name] = 'Please choose a valid '.$field['label'].'.';
                    }
                    $data[$name] = $value === '' ? NULL : $value;
                    break;
                case 'url':
                    if ($value !== '' && ( ! preg_match('#^https?://#i', $value) || ! filter_var(str_replace(' ', '%20', $value), FILTER_VALIDATE_URL))) {
                        $errors[$name] = $field['label'].' must be a full address starting with http:// or https://';
                    }
                    $data[$name] = $value;
                    break;
                case 'datetime':
                    $time = $value === '' ? time() : strtotime($value);
                    if ($time === FALSE) {
                        $errors[$name] = 'Please enter a valid date.';
                    } elseif ($value !== '' || ! $row) {
                        $data[$name] = date('Y-m-d H:i:s', $time);
                    }
                    break;
                case 'slug':
                    $protected = $row && ! empty($res['protected_slugs']) && in_array($row->$name, $res['protected_slugs'], TRUE);
                    if ($protected) {
                        break;
                    }
                    $base = slugify($value !== '' ? $value : $this->input->post($field['from']));
                    // existing underscore slugs (classic service pages) are kept as typed
                    if ($row && $value === $row->$name) {
                        $base = $value;
                    }
                    $slug = $base;
                    for ($n = 2; $this->Data_model->slug_exists($res['table'], $slug, $id, $res['where']); $n++) {
                        $slug = $base.'-'.$n;
                    }
                    $data[$name] = $slug;
                    break;
                default:
                    $data[$name] = $value;
            }
        }

        if ( ! $errors) {
            foreach ($uploads as $name => $dir) {
                $path = $this->image_upload->store($name, $dir);
                if ($path === FALSE) {
                    $errors[$name] = $this->image_upload->error;
                } else {
                    $data[$name] = $path;
                }
            }
        }
        if ($errors) {
            return $this->form($res, $row, $errors);
        }

        if ($this->db->field_exists('updated_at', $res['table'])) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }
        if ($row) {
            $ok = $this->Data_model->update($res['table'], $row->id, $data);
        } else {
            if ($this->db->field_exists('created_at', $res['table'])) {
                $data['created_at'] = date('Y-m-d H:i:s');
            }
            $ok = $this->Data_model->insert($res['table'], $data + $res['where']);
        }
        $this->done($ok, $ok ? $res['singular'].($row ? ' updated' : ' added').' successfully.' : 'Something went wrong.', 'admin/manage/'.$key);
    }

    public function toggle($key = '', $id = 0)
    {
        $this->require_post();
        $res = $this->resource($key);
        $row = $this->row($res, $id);
        if ( ! isset($row->is_published)) {
            show_404();
        }
        $data = array('is_published' => $row->is_published ? 0 : 1);
        $ok = $this->Data_model->update($res['table'], $row->id, $data);
        $this->done($ok, $res['singular'].($data['is_published'] ? ' published.' : ' unpublished.'), 'admin/manage/'.$key);
    }

    public function delete($key = '', $id = 0)
    {
        $this->require_post();
        $res = $this->resource($key);
        if ( ! empty($res['no_delete'])) {
            show_404();
        }
        $row = $this->row($res, $id);
        if ( ! empty($res['protected_slugs']) && in_array($row->slug, $res['protected_slugs'], TRUE)) {
            $this->done(FALSE, 'This page is required by the website. Unpublish it instead of deleting.', 'admin/manage/'.$key);
        }
        $data = array('status' => 0);
        if (isset($row->slug)) {
            $data['slug'] = substr($row->slug, 0, 130).'--deleted-'.$row->id; // free the address for reuse
        }
        $ok = $this->Data_model->update($res['table'], $row->id, $data);
        if ($ok && $res['table'] === 'categories') {
            $target = $row->type === 'blog' ? 'bloglist' : 'projects';
            $this->db->where('category_id', $row->id)->update($target, array('category_id' => NULL));
        }
        $this->done($ok, $ok ? $res['singular'].' deleted.' : 'Delete failed.', 'admin/manage/'.$key);
    }

    /** Shortcuts to the two legal pages. */
    public function policy($slug = 'privacy-policy')
    {
        $page = $this->db->get_where('cms_pages', array('slug' => $slug, 'status' => 1))->row();
        if ( ! $page) {
            show_404();
        }
        redirect('admin/edit/pages/'.$page->id);
    }

    /* =============== contact inquiries =============== */

    public function inquiries()
    {
        $status = (string) $this->input->get('status');
        if ( ! array_key_exists($status, self::STATUSES)) {
            $status = '';
        }
        $this->adminView('inquiries', array(
            'enquiries' => $this->Data_model->enquiries($status), 'status' => $status,
            'counts' => $this->Data_model->enquiry_counts(), 'statuses' => self::STATUSES,
        ));
    }

    private function enquiry($id)
    {
        $row = $this->db->get_where('contact_enquiry', array('id' => (int) $id, 'status' => 1))->row();
        if ( ! $row) {
            show_404();
        }
        return $row;
    }

    public function inquiry($id = 0)
    {
        $row = $this->enquiry($id);
        if ( ! $row->is_read) {
            $this->Data_model->update('contact_enquiry', $row->id, array('is_read' => 1));
        }
        $this->adminView('inquiry_view', array('enquiry' => $row, 'history' => $this->Data_model->enquiry_history($row->id), 'statuses' => self::STATUSES));
    }

    public function inquiry_update($id = 0)
    {
        $this->require_post();
        $row = $this->enquiry($id);
        $status = (string) $this->input->post('inquiry_status');
        $note = mb_substr(trim((string) $this->input->post('note')), 0, 2000);
        if ( ! array_key_exists($status, self::STATUSES)) {
            $this->done(FALSE, 'Please choose a valid status.', 'admin/inquiry/'.$row->id);
        }
        $data = array('inquiry_status' => $status, 'is_read' => 1, 'updated_at' => date('Y-m-d H:i:s'));
        if ($note !== '') {
            $data['admin_notes'] = $note;
        }
        $this->db->trans_start();
        $this->Data_model->update('contact_enquiry', $row->id, $data);
        if ($status !== $row->inquiry_status || $note !== '') {
            $this->Data_model->insert('enquiry_history', array(
                'enquiry_id' => $row->id, 'admin_id' => $this->admin->id, 'old_status' => $row->inquiry_status,
                'new_status' => $status, 'note' => $note, 'created_at' => date('Y-m-d H:i:s'),
            ));
        }
        $this->db->trans_complete();
        $this->done($this->db->trans_status(), 'Inquiry updated.', 'admin/inquiry/'.$row->id);
    }

    public function inquiry_unread($id = 0)
    {
        $this->require_post();
        $row = $this->enquiry($id);
        $this->Data_model->update('contact_enquiry', $row->id, array('is_read' => 0));
        $this->done(TRUE, 'Marked as unread.', 'admin/inquiries');
    }

    public function inquiry_delete($id = 0)
    {
        $this->require_post();
        $row = $this->enquiry($id);
        $ok = $this->Data_model->update('contact_enquiry', $row->id, array('status' => 0));
        $this->done($ok, 'Inquiry deleted.', 'admin/inquiries');
    }

    public function inquiries_export()
    {
        $rows = array(array('Date', 'Name', 'Email', 'Phone', 'Subject', 'Message', 'Status', 'Source', 'Notes'));
        foreach ($this->Data_model->enquiries() as $r) {
            $rows[] = array($r->created_at, $r->name, $r->email, $r->phone, $r->subject, $r->message, $r->inquiry_status, $r->source, $r->admin_notes);
        }
        $this->csv('inquiries-'.date('Ymd').'.csv', $rows);
    }

    private function csv($filename, array $rows)
    {
        $out = fopen('php://temp', 'r+');
        foreach ($rows as $row) {
            // stop spreadsheet apps from running visitor input as formulas
            fputcsv($out, array_map(function ($v) { return preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'".$v : $v; }, $row));
        }
        rewind($out);
        $this->load->helper('download');
        force_download($filename, "\xEF\xBB\xBF".stream_get_contents($out), 'text/csv');
    }

    /* =============== comments & subscribers =============== */

    public function comments()
    {
        $this->adminView('comments', array('comments' => $this->Data_model->admin_comments()));
    }

    private function comment($id)
    {
        $row = $this->db->get_where('blog_comments', array('id' => (int) $id, 'status' => 1))->row();
        if ( ! $row) {
            show_404();
        }
        return $row;
    }

    public function comment_toggle($id = 0)
    {
        $this->require_post();
        $row = $this->comment($id);
        $this->Data_model->update('blog_comments', $row->id, array('is_approved' => $row->is_approved ? 0 : 1));
        $this->done(TRUE, $row->is_approved ? 'Comment hidden.' : 'Comment approved.', 'admin/comments');
    }

    public function comment_delete($id = 0)
    {
        $this->require_post();
        $row = $this->comment($id);
        $this->Data_model->update('blog_comments', $row->id, array('status' => 0));
        $this->done(TRUE, 'Comment deleted.', 'admin/comments');
    }

    public function subscribers()
    {
        $this->adminView('subscribers', array('subscribers' => $this->db->where('status', 1)->order_by('id', 'DESC')->get('newsletter_subscribers')->result()));
    }

    public function subscriber_delete($id = 0)
    {
        $this->require_post();
        $this->db->delete('newsletter_subscribers', array('id' => (int) $id));
        $this->done(TRUE, 'Subscriber removed.', 'admin/subscribers');
    }

    public function subscribers_export()
    {
        $rows = array(array('Email', 'Subscribed On'));
        foreach ($this->db->where('status', 1)->order_by('id', 'DESC')->get('newsletter_subscribers')->result() as $r) {
            $rows[] = array($r->email, $r->created_at);
        }
        $this->csv('subscribers-'.date('Ymd').'.csv', $rows);
    }

    /* =============== website settings =============== */

    public function settings($group = 'general')
    {
        $groups = $this->config->item('site_settings');
        if ( ! isset($groups[$group])) {
            show_404();
        }
        $errors = array();
        if ($this->input->method() === 'post') {
            $values = $uploads = array();
            foreach ($groups[$group]['fields'] as $name => $field) {
                $value = trim((string) $this->input->post($name));
                if ($field['type'] === 'image') {
                    if ($this->image_upload->provided($name)) {
                        if ($this->image_upload->check($name)) {
                            $uploads[$name] = $field['dir'];
                        } else {
                            $errors[$name] = $this->image_upload->error;
                        }
                    }
                    continue;
                }
                if ($field['type'] === 'checkbox') {
                    $value = $value ? '1' : '0';
                } elseif ($value === '' && isset($field['rules']) && strpos($field['rules'], 'required') !== FALSE) {
                    $errors[$name] = $field['label'].' is required.';
                } elseif ($value !== '' && $field['type'] === 'url' && ! preg_match('#^https?://\S+$#i', $value)) {
                    $errors[$name] = $field['label'].' must start with http:// or https://';
                } elseif ($value !== '' && $field['type'] === 'email' && ! filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$name] = 'Please enter a valid email address.';
                } elseif ($value !== '' && $field['type'] === 'number' && ! ctype_digit($value)) {
                    $errors[$name] = $field['label'].' must be a whole number.';
                }
                $values[$name] = $value;
            }
            if ( ! $errors) {
                foreach ($uploads as $name => $dir) {
                    $path = $this->image_upload->store($name, $dir);
                    if ($path === FALSE) {
                        $errors[$name] = $this->image_upload->error;
                    } else {
                        $values[$name] = $path;
                    }
                }
            }
            if ( ! $errors) {
                foreach ($values as $name => $value) {
                    $this->Data_model->save_setting($name, $value);
                }
                $this->done(TRUE, 'Settings saved.', 'admin/settings/'.$group);
            }
        }
        $this->adminView('settings', array('groups' => $groups, 'group' => $group, 'values' => $this->Data_model->settings(), 'errors' => $errors));
    }

    /* =============== profile =============== */

    public function edit_profile()
    {
        $this->adminView('edit_profile');
    }

    public function updateProfile()
    {
        $this->require_post();
        $this->form_validation->set_rules('name', 'Name', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[255]');
        if ( ! $this->form_validation->run()) {
            $this->done(FALSE, trim(strip_tags(validation_errors())), 'admin/edit_profile');
        }
        $data = array('name' => $this->input->post('name'), 'email' => $this->input->post('email'), 'updated_at' => date('Y-m-d H:i:s'));
        if ($this->db->where('email', $data['email'])->where('id !=', $this->admin->id)->count_all_results('tbl_login')) {
            $this->done(FALSE, 'That email is already used by another account.', 'admin/edit_profile');
        }
        if ($this->image_upload->provided('image')) {
            $path = $this->image_upload->check('image') ? $this->image_upload->store('image', 'admin') : FALSE;
            if ($path === FALSE) {
                $this->done(FALSE, $this->image_upload->error, 'admin/edit_profile');
            }
            $data['image'] = $path;
        }
        $ok = $this->Data_model->update('tbl_login', $this->admin->id, $data);
        $this->done($ok, 'Profile updated.', 'admin/edit_profile');
    }

    public function changePassword()
    {
        $this->require_post();
        $new = (string) $this->input->post('new_password');
        $error = '';
        if ( ! password_verify((string) $this->input->post('old_password'), $this->admin->password)) {
            $error = 'Old password is incorrect.';
        } elseif ( ! $this->strong_password($new)) {
            $error = 'The new password needs at least 8 characters, with letters and numbers.';
        } elseif ($new !== (string) $this->input->post('confirm_password')) {
            $error = 'Confirm password does not match.';
        }
        if ($error) {
            $this->done(FALSE, $error, 'admin/edit_profile');
        }
        $hash = password_hash($new, PASSWORD_DEFAULT);
        $this->Data_model->update('tbl_login', $this->admin->id, array('password' => $hash, 'updated_at' => date('Y-m-d H:i:s')));
        $this->Login_model->forget($this->admin->id);
        $this->session->sess_regenerate(TRUE);
        $this->session->set_userdata('admin_stamp', $this->Login_model->stamp($hash));
        $this->done(TRUE, 'Password changed successfully.', 'admin/edit_profile');
    }

    private function strong_password($password)
    {
        return strlen($password) >= 8 && strlen($password) <= 72 && preg_match('/[A-Za-z]/', $password) && preg_match('/\d/', $password);
    }

    /* =============== sub admins (Super Admin only) =============== */

    private function subadmin($id)
    {
        $row = $this->db->where('role !=', 'Super Admin')->where('deleted_at IS NULL', NULL, FALSE)
            ->get_where('tbl_login', array('id' => (int) $id))->row();
        if ( ! $row) {
            show_404();
        }
        return $row;
    }

    public function subadmins()
    {
        $rows = $this->db->where('role !=', 'Super Admin')->where('deleted_at IS NULL', NULL, FALSE)
            ->order_by('id', 'DESC')->get('tbl_login')->result();
        $this->adminView('subadmins', array('rows' => $rows));
    }

    public function subadmin_form($id = 0)
    {
        $this->adminView('subadmin_form', array('row' => $id ? $this->subadmin($id) : NULL, 'errors' => array()));
    }

    public function subadmin_save($id = 0)
    {
        $this->require_post();
        $row = $id ? $this->subadmin($id) : NULL;
        $this->form_validation->set_rules('name', 'Name', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[255]');
        $this->form_validation->set_error_delimiters('', '');
        $errors = $this->form_validation->run() ? array() : $this->form_validation->error_array();

        $email = trim((string) $this->input->post('email'));
        if ( ! isset($errors['email']) && $this->db->where('email', $email)->where('id !=', $row ? $row->id : 0)->count_all_results('tbl_login')) {
            $errors['email'] = 'That email is already used by another account.';
        }
        $password = (string) $this->input->post('password');
        if (( ! $row || $password !== '') && ! $this->strong_password($password)) {
            $errors['password'] = 'Use at least 8 characters, with letters and numbers.';
        } elseif ($password !== (string) $this->input->post('confirm_password')) {
            $errors['confirm_password'] = 'Confirm password does not match.';
        }
        $chosen = $this->input->post('permissions');
        $chosen = array_values(array_intersect(array_keys(admin_permissions()), is_array($chosen) ? $chosen : array()));

        $data = array(
            'name' => trim((string) $this->input->post('name')), 'email' => $email, 'permissions' => implode(',', $chosen),
            'status' => $this->input->post('status') ? 1 : 0, 'updated_at' => date('Y-m-d H:i:s'),
        );
        $upload = $this->image_upload->provided('image');
        if ($upload && ! $this->image_upload->check('image')) {
            $errors['image'] = $this->image_upload->error;
        }
        if ( ! $errors && $upload) {
            $path = $this->image_upload->store('image', 'admin');
            if ($path === FALSE) {
                $errors['image'] = $this->image_upload->error;
            } else {
                $data['image'] = $path;
            }
        }
        if ($errors) {
            return $this->adminView('subadmin_form', array('row' => $row, 'errors' => $errors));
        }

        if ($password !== '') {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        if ($password !== '' || ! $data['status']) {
            $data['remember_token'] = NULL;
            $data['remember_expires'] = NULL;
        }
        if ($row) {
            $ok = $this->Data_model->update('tbl_login', $row->id, $data);
        } else {
            $data['role'] = 'Admin';
            $data['user_id'] = 'BTS'.strtoupper(bin2hex(random_bytes(4)));
            $data['created_at'] = date('Y-m-d H:i:s');
            $ok = $this->Data_model->insert('tbl_login', $data);
        }
        $this->done($ok, $ok ? 'Sub admin '.($row ? 'updated' : 'added').' successfully.' : 'Something went wrong.', 'admin/subadmins');
    }

    public function subadmin_toggle($id = 0)
    {
        $this->require_post();
        $row = $this->subadmin($id);
        $data = array('status' => $row->status ? 0 : 1, 'remember_token' => NULL, 'remember_expires' => NULL);
        $ok = $this->Data_model->update('tbl_login', $row->id, $data);
        $this->done($ok, $data['status'] ? 'Account enabled.' : 'Account disabled.', 'admin/subadmins');
    }

    public function subadmin_delete($id = 0)
    {
        $this->require_post();
        $row = $this->subadmin($id);
        // the record is kept so inquiry history still shows who made each change
        $ok = $this->Data_model->update('tbl_login', $row->id, array(
            'status' => 0, 'deleted_at' => date('Y-m-d H:i:s'), 'email' => 'deleted-'.$row->id.'-'.time().'@invalid',
            'remember_token' => NULL, 'remember_expires' => NULL,
        ));
        $this->done($ok, 'Sub admin deleted.', 'admin/subadmins');
    }
}
