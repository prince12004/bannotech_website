<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Public website. */
class Welcome extends Public_Controller
{
    const BLOGS_PER_PAGE = 9;
    const MAX_ENQUIRIES_PER_10_MIN = 10;

    public function index()
    {
        $this->render('index', array(
            'bloglist' => $this->Data_model->blogs(3),
            'team'     => $this->Data_model->team(),
            'projects' => array_slice($this->Data_model->projects(TRUE), 0, $this->limit_setting('home_projects_limit', 6)),
        ), 'home');
    }

    public function about()
    {
        $this->render('about', array('heading' => 'About Us', 'team' => $this->Data_model->team()));
    }

    public function blog()
    {
        $filter = array(
            'category' => mb_substr(trim((string) $this->input->get('category')), 0, 150),
            'tag'      => mb_substr(trim((string) $this->input->get('tag')), 0, 60),
            'q'        => mb_substr(trim((string) $this->input->get('q')), 0, 100),
        );
        $total = $this->Data_model->count_blogs($filter);
        $pages = max(1, (int) ceil($total / self::BLOGS_PER_PAGE));
        $current = min($pages, max(1, (int) $this->input->get('p')));

        $this->render('blog', array(
            'heading'  => 'Blog',
            'bloglist' => $this->Data_model->blogs(self::BLOGS_PER_PAGE, ($current - 1) * self::BLOGS_PER_PAGE, $filter),
            'filter'   => $filter,
            'pages'    => $pages,
            'current'  => $current,
        ));
    }

    public function blog_details($id = 0)
    {
        $blog = $this->Data_model->blog($id);
        if ( ! $blog) {
            return $this->not_found();
        }
        $this->render('blog_details', array(
            'heading'     => $blog->blog_title,
            'blog'        => $blog,
            'recentBlogs' => $this->Data_model->blogs(3),
            'categories'  => $this->Data_model->blog_categories(),
            'tags'        => $this->Data_model->blog_tags(),
            'comments'    => $this->Data_model->comments($blog->id),
        ), 'blog', array(
            'title'       => $blog->meta_title ? trim($blog->meta_title) : trim($blog->blog_title).' | '.setting('site_name'),
            'keywords'    => $blog->meta_key,
            'description' => $blog->meta_description ? $blog->meta_description : html_entity_decode(summary($blog->Blog_content, 155), ENT_QUOTES, 'UTF-8'),
        ));
    }

    public function addBlogComment()
    {
        if ($this->input->method() !== 'post') {
            redirect('blog');
        }
        $blog = $this->Data_model->blog($this->input->post('blog_id'));
        if ( ! $blog) {
            return $this->not_found();
        }
        $this->form_validation->set_rules('name', 'Name', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[100]');
        $this->form_validation->set_rules('message', 'Message', 'trim|required|max_length[2000]');
        $back = 'blog_details/'.$blog->id;

        if ($this->input->post('website') !== NULL && $this->input->post('website') !== '') {
            redirect($back); // honeypot
        }
        if ( ! $this->form_validation->run()) {
            $this->session->set_flashdata('error', trim(strip_tags(validation_errors())));
            $this->session->set_flashdata('old', array('name' => $this->input->post('name'), 'email' => $this->input->post('email'), 'message' => $this->input->post('message')));
            redirect($back.'#comment-form');
        }
        $moderate = setting('comments_require_approval') === '1';
        $this->Data_model->insert('blog_comments', array(
            'blog_id' => $blog->id, 'name' => $this->input->post('name'), 'email' => $this->input->post('email'),
            'message' => $this->input->post('message'), 'is_approved' => $moderate ? 0 : 1, 'create_at' => date('Y-m-d H:i:s'),
        ));
        $this->session->set_flashdata('success', $moderate ? 'Thank you. Your comment will appear after review.' : 'Your comment has been submitted successfully.');
        redirect($back.'#comment-form');
    }

    public function faq()
    {
        $this->render('faq', array('heading' => 'FAQ', 'faqs' => $this->Data_model->faqs()));
    }

    /** Contact page; also receives every enquiry form on the website (AJAX or normal post). */
    public function contact()
    {
        $errors = array();
        if ($this->input->method() === 'post') {
            $result = $this->save_enquiry();
            if ($this->input->is_ajax_request()) {
                return $this->json($result, $result['ok'] ? 200 : $result['code']);
            }
            if ($result['ok']) {
                $this->session->set_flashdata('lead_success', $result['message']);
                redirect($this->input->post('redirect_page') === 'index' ? '' : 'contact');
            }
            $errors = $result['errors'];
            $data_error = $result['message'];
        }
        $this->render('contact', array('heading' => 'Contact', 'errors' => $errors, 'form_error_message' => isset($data_error) ? $data_error : ''));
    }

    private function save_enquiry()
    {
        $success = setting('contact_success_message', 'Your message has been sent successfully.');
        // Hidden field only bots fill in
        if ((string) $this->input->post('website') !== '') {
            return array('ok' => TRUE, 'message' => $success);
        }

        $source = (string) $this->input->post('source');
        if ( ! in_array($source, array('contact', 'home', 'services', 'sidebar', 'chat'), TRUE)) {
            $source = 'contact';
        }
        $short = in_array($source, array('sidebar', 'chat'), TRUE); // the compact forms

        $this->form_validation->set_rules('name', 'Name', 'trim|required|min_length[2]|max_length[100]');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[150]');
        $this->form_validation->set_rules('phone', 'Phone number', 'trim|'.($short ? '' : 'required|').'callback__valid_phone');
        $this->form_validation->set_rules('subject', 'Subject', 'trim|'.($short ? '' : 'required|').'max_length[200]');
        $this->form_validation->set_rules('message', 'Message', 'trim|required|min_length[3]|max_length[3000]');
        $this->form_validation->set_error_delimiters('', '');

        if ( ! $this->form_validation->run()) {
            return array('ok' => FALSE, 'code' => 422, 'message' => 'Please correct the highlighted fields.', 'errors' => $this->form_validation->error_array());
        }
        $ip = $this->input->ip_address();
        if ($this->Data_model->recent_enquiries_from($ip, 10) >= self::MAX_ENQUIRIES_PER_10_MIN) {
            return array('ok' => FALSE, 'code' => 429, 'message' => 'You have sent several messages already. Please try again in a few minutes.', 'errors' => array());
        }

        $subject = (string) $this->input->post('subject');
        if ($subject === '') {
            $subject = $source === 'chat' ? 'Chat enquiry' : 'Free quote request';
        }
        $debug = $this->db->db_debug;
        $this->db->db_debug = FALSE; // show a friendly message instead of a database error page
        $saved = $this->Data_model->insert('contact_enquiry', array(
            'name' => $this->input->post('name'), 'email' => $this->input->post('email'), 'phone' => (string) $this->input->post('phone'),
            'subject' => $subject, 'message' => $this->input->post('message'), 'source' => $source,
            'ip_address' => $ip, 'user_agent' => mb_substr((string) $this->input->user_agent(), 0, 255), 'created_at' => date('Y-m-d H:i:s'),
        ));
        $this->db->db_debug = $debug;

        if ( ! $saved) {
            log_message('error', 'Contact enquiry could not be saved.');
            return array('ok' => FALSE, 'code' => 500, 'message' => 'Something went wrong. Please try again or call us.', 'errors' => array());
        }
        return array('ok' => TRUE, 'message' => $success);
    }

    public function _valid_phone($phone)
    {
        if ($phone === '' || $phone === NULL) {
            return TRUE;
        }
        $digits = strlen(preg_replace('/\D/', '', $phone));
        if (preg_match('/^\+?[0-9\s().\-]{7,30}$/', $phone) && $digits >= 7 && $digits <= 15) {
            return TRUE;
        }
        $this->form_validation->set_message('_valid_phone', 'Please enter a valid phone number.');
        return FALSE;
    }

    public function subscribe()
    {
        if ($this->input->method() !== 'post') {
            redirect('');
        }
        $email = trim((string) $this->input->post('email'));
        $ok = strlen($email) <= 190 && filter_var($email, FILTER_VALIDATE_EMAIL);
        if ($ok && (string) $this->input->post('website') === '') {
            $this->Data_model->subscribe(strtolower($email), $this->input->ip_address());
        }
        $message = $ok ? 'You are subscribed. Thank you!' : 'Please enter a valid email address.';
        if ($this->input->is_ajax_request()) {
            return $this->json(array('ok' => (bool) $ok, 'message' => $message, 'errors' => $ok ? array() : array('email' => $message)), $ok ? 200 : 422);
        }
        $this->session->set_flashdata($ok ? 'lead_success' : 'lead_error', $message);
        redirect('');
    }

    private function json(array $payload, $code)
    {
        $this->output->set_status_header($code)->set_content_type('application/json', 'utf-8')->set_output(json_encode($payload));
    }

    /** A card limit from General settings, kept between 3 and 48. */
    private function limit_setting($key, $default)
    {
        $value = (int) setting($key, $default);
        return $value > 0 ? max(3, min(48, $value)) : $default;
    }

    public function projects()
    {
        $this->render('projects', array('heading' => 'Portfolio', 'projects' => $this->Data_model->projects(), 'limit' => $this->limit_setting('projects_page_limit', 9)));
    }

    public function project_details($id = 0)
    {
        $project = $this->Data_model->project($id);
        if ( ! $project) {
            return $this->not_found();
        }
        // three more projects, same category first
        $related = array_values(array_filter($this->Data_model->projects(), function ($p) use ($project) {
            return $p->id !== $project->id && $p->website_url !== $project->website_url;
        }));
        usort($related, function ($a, $b) use ($project) {
            return array($a->category_id !== $project->category_id, (int) $a->sort_order) <=> array($b->category_id !== $project->category_id, (int) $b->sort_order);
        });
        $this->render('project_details', array('heading' => $project->title, 'project' => $project, 'related' => array_slice($related, 0, 3)), 'projects', array(
            'title' => $project->title.' | '.setting('site_name'), 'description' => html_entity_decode(summary($project->description, 155), ENT_QUOTES, 'UTF-8'),
        ));
    }

    public function team()
    {
        $this->render('team', array('heading' => 'Team Members', 'team' => $this->Data_model->team()));
    }

    public function team_details($id = 0)
    {
        $member = $this->Data_model->member($id);
        if ( ! $member) {
            return $this->not_found();
        }
        $this->render('team_details', array('heading' => $member->name, 'team' => $member), 'team', array(
            'title' => $member->name.' | '.setting('site_name'), 'description' => html_entity_decode(summary($member->description, 155), ENT_QUOTES, 'UTF-8'),
        ));
    }

    public function services()
    {
        $this->render('services', array('heading' => 'Services'));
    }

    public function service($slug = '')
    {
        $service = $this->Data_model->service($slug);
        if ( ! $service) {
            return $this->not_found();
        }
        $this->render('service_details', array('heading' => $service->title, 'service' => $service, 'service_faqs' => $this->Data_model->faqs($service->id)), 'services', array(
            'title' => $service->meta_title ? $service->meta_title : $service->title.' | '.setting('site_name'),
            'keywords' => $service->meta_key, 'description' => $service->meta_description,
        ));
    }

    public function page($slug = '')
    {
        $content = $this->Data_model->cms_page($slug);
        if ( ! $content) {
            return $this->not_found();
        }
        $this->render('cms_page', array('heading' => $content->title, 'content' => $content), $slug, array(
            'title' => $content->meta_title ? $content->meta_title : $content->title.' | '.setting('site_name'),
            'keywords' => $content->meta_key, 'description' => $content->meta_description,
        ));
    }

    public function not_found()
    {
        $this->output->set_status_header(404);
        $this->render('not_found', array('heading' => 'Page Not Found'), 'not-found');
    }
}
