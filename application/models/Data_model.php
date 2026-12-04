<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** All database access. Every query goes through the query builder, which escapes values. */
class Data_model extends CI_Model
{
    /* ---------------- generic helpers ---------------- */

    private function visible($table)
    {
        $this->db->where($table.'.status', 1)->where($table.'.is_published', 1);
    }

    /** Published, non-deleted rows in display order. */
    public function published($table, array $where = array(), $limit = NULL)
    {
        $this->visible($table);
        if ($where) {
            $this->db->where($where);
        }
        $this->db->order_by('sort_order', 'ASC')->order_by('id', 'ASC');
        if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->get($table)->result();
    }

    public function find($table, $id)
    {
        return $this->db->get_where($table, array('id' => (int) $id))->row();
    }

    public function insert($table, array $data)
    {
        return $this->db->insert($table, $data) ? $this->db->insert_id() : FALSE;
    }

    public function update($table, $id, array $data)
    {
        return $this->db->where('id', (int) $id)->update($table, $data);
    }

    public function slug_exists($table, $slug, $ignore_id = 0, array $where = array())
    {
        if ($where) {
            $this->db->where($where);
        }
        return $this->db->where('slug', $slug)->where('id !=', (int) $ignore_id)->count_all_results($table) > 0;
    }

    /* ---------------- settings / SEO / pages ---------------- */

    public function settings()
    {
        $out = array();
        foreach ($this->db->get('settings')->result() as $row) {
            $out[$row->setting_key] = $row->setting_value;
        }
        return $out;
    }

    public function save_setting($key, $value)
    {
        return $this->db->query(
            'INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)',
            array($key, $value)
        );
    }

    public function page_meta($key)
    {
        return $this->db->get_where('pages', array('page_key' => $key, 'status' => 1))->row();
    }

    public function cms_page($slug)
    {
        $this->visible('cms_pages');
        return $this->db->where('slug', $slug)->get('cms_pages')->row();
    }

    /* ---------------- blog ---------------- */

    private function blog_query(array $filter)
    {
        $this->db->from('bloglist')
            ->join('categories', 'categories.id = bloglist.category_id AND categories.status = 1 AND categories.is_published = 1', 'left');
        $this->visible('bloglist');
        $this->db->where('bloglist.publish_date <=', date('Y-m-d H:i:s'));
        if ( ! empty($filter['category'])) {
            $this->db->where('categories.slug', $filter['category']);
        }
        if ( ! empty($filter['tag'])) {
            $this->db->like('bloglist.tags', $filter['tag']);
        }
        if ( ! empty($filter['q'])) {
            $this->db->group_start()->like('bloglist.blog_title', $filter['q'])->or_like('bloglist.Blog_content', $filter['q'])->group_end();
        }
    }

    private function blog_select()
    {
        $this->db->select('bloglist.*, categories.name AS category_name, categories.slug AS category_slug,
            (SELECT COUNT(*) FROM blog_comments c WHERE c.blog_id = bloglist.id AND c.status = 1 AND c.is_approved = 1) AS comment_count', FALSE);
    }

    public function blogs($limit = 0, $offset = 0, array $filter = array())
    {
        $this->blog_select();
        $this->blog_query($filter);
        $this->db->order_by('bloglist.publish_date', 'DESC')->order_by('bloglist.id', 'DESC');
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        return $this->db->get()->result();
    }

    public function count_blogs(array $filter = array())
    {
        $this->blog_query($filter);
        return $this->db->count_all_results();
    }

    public function blog($id)
    {
        $this->blog_select();
        $this->blog_query(array());
        return $this->db->where('bloglist.id', (int) $id)->get()->row();
    }

    public function blog_categories()
    {
        return $this->db->query(
            "SELECT c.name, c.slug, COUNT(b.id) AS total FROM categories c
             JOIN bloglist b ON b.category_id = c.id AND b.status = 1 AND b.is_published = 1 AND b.publish_date <= ?
             WHERE c.type = 'blog' AND c.status = 1 AND c.is_published = 1
             GROUP BY c.id ORDER BY c.sort_order, c.name", array(date('Y-m-d H:i:s')))->result();
    }

    public function blog_tags($limit = 15)
    {
        $tags = array();
        foreach ($this->blogs() as $blog) {
            foreach (split_list($blog->tags, '/,/') as $tag) {
                $tags[mb_strtolower($tag)] = $tag;
            }
        }
        return array_slice(array_values($tags), 0, $limit);
    }

    public function comments($blog_id)
    {
        return $this->db->where(array('blog_id' => (int) $blog_id, 'status' => 1, 'is_approved' => 1))
            ->order_by('id', 'DESC')->get('blog_comments')->result();
    }

    public function admin_comments()
    {
        return $this->db->select('blog_comments.*, bloglist.blog_title AS title')
            ->from('blog_comments')->join('bloglist', 'bloglist.id = blog_comments.blog_id')
            ->where('blog_comments.status', 1)->where('bloglist.status', 1)
            ->order_by('blog_comments.id', 'DESC')->get()->result();
    }

    /* ---------------- projects ---------------- */

    private function project_query()
    {
        $this->db->select('projects.*, categories.name AS category_name, categories.slug AS category_slug')->from('projects')
            ->join('categories', 'categories.id = projects.category_id AND categories.status = 1 AND categories.is_published = 1', 'left');
        $this->visible('projects');
    }

    public function projects($home_only = FALSE)
    {
        $this->project_query();
        if ($home_only) {
            $this->db->where('projects.show_on_home', 1);
        }
        return $this->db->order_by('projects.sort_order', 'ASC')->order_by('projects.id', 'DESC')->get()->result();
    }

    public function project($id)
    {
        $this->project_query();
        return $this->db->where('projects.id', (int) $id)->get()->row();
    }

    /* ---------------- team / services / FAQ ---------------- */

    public function team()
    {
        return $this->published('team');
    }

    public function member($id)
    {
        $this->visible('team');
        return $this->db->where('id', (int) $id)->get('team')->row();
    }

    public function services()
    {
        static $cache = NULL;
        if ($cache === NULL) {
            $cache = $this->published('services');
        }
        return $cache;
    }

    public function service($slug)
    {
        $this->visible('services');
        return $this->db->where('slug', $slug)->get('services')->row();
    }

    /** General FAQs, or the FAQs of one service. */
    public function faqs($service_id = NULL)
    {
        $this->visible('faq');
        $this->db->where('service_id', $service_id);
        return $this->db->order_by('sort_order', 'ASC')->order_by('id', 'ASC')->get('faq')->result();
    }

    /* ---------------- enquiries / newsletter ---------------- */

    public function recent_enquiries_from($ip, $minutes)
    {
        return $this->db->where('ip_address', $ip)->where('created_at >', date('Y-m-d H:i:s', time() - $minutes * 60))
            ->count_all_results('contact_enquiry');
    }

    public function enquiries($status = '', $limit = 0)
    {
        $this->db->where('status', 1);
        if ($status !== '') {
            $this->db->where('inquiry_status', $status);
        }
        if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->order_by('created_at', 'DESC')->order_by('id', 'DESC')->get('contact_enquiry')->result();
    }

    public function enquiry_counts()
    {
        $out = array('new' => 0, 'in_progress' => 0, 'resolved' => 0, 'closed' => 0);
        $rows = $this->db->select('inquiry_status, COUNT(*) AS total')->where('status', 1)->group_by('inquiry_status')->get('contact_enquiry')->result();
        foreach ($rows as $row) {
            $out[$row->inquiry_status] = (int) $row->total;
        }
        return $out;
    }

    public function count_new_enquiries()
    {
        return $this->db->where(array('status' => 1, 'is_read' => 0))->count_all_results('contact_enquiry');
    }

    public function enquiry_history($id)
    {
        return $this->db->select('enquiry_history.*, tbl_login.name AS admin_name')->from('enquiry_history')
            ->join('tbl_login', 'tbl_login.id = enquiry_history.admin_id', 'left')
            ->where('enquiry_id', (int) $id)->order_by('enquiry_history.id', 'DESC')->get()->result();
    }

    public function subscribe($email, $ip)
    {
        return $this->db->query(
            'INSERT INTO newsletter_subscribers (email, ip_address, created_at) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE status = 1',
            array($email, $ip, date('Y-m-d H:i:s'))
        );
    }
}
