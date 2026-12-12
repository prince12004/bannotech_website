<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 * Every content type the admin can manage. Adding a field here adds it to the
 * form, validation and saving automatically.
 *
 * field types: text, email, url, number, textarea, editor, select, image, datetime, checkbox, slug
 */
$seo = array(
    'meta_title'       => array('label' => 'Meta Title', 'type' => 'text', 'rules' => 'max_length[255]', 'section' => 'Search engine (SEO)'),
    'meta_key'         => array('label' => 'Meta Keywords', 'type' => 'text', 'rules' => 'max_length[500]'),
    'meta_description' => array('label' => 'Meta Description', 'type' => 'textarea', 'rules' => 'max_length[500]'),
);
$order = array('label' => 'Display Order', 'type' => 'number', 'col' => 6, 'help' => 'Lower numbers show first.');
$published = array('label' => 'Published (visible on website)', 'type' => 'checkbox', 'default' => 1, 'col' => 6);
$team_published = $published;
$team_published['default'] = 0;
$icons = array('icon-complete', 'icon-costumer', 'icon-customer', 'icon-trophy', 'icon-rating', 'icon-award', 'icon-certified', 'icon-ux-design',
    'icon-social-media-marketing', 'icon-financial-risk', 'icon-financial', 'icon-promotion', 'icon-monitor', 'icon-software-development', 'icon-execution', 'icon-results');
$icons = array_combine($icons, $icons);

$config['admin_resources'] = array(

    'blog' => array(
        'table' => 'bloglist', 'title' => 'Blog Posts', 'singular' => 'Blog Post', 'order' => array('publish_date' => 'DESC', 'id' => 'DESC'),
        'view_url' => 'blog_details/{id}', 'name_field' => 'blog_title',
        'columns' => array('image' => 'Image', 'blog_title' => 'Title', 'category_id' => 'Category', 'publish_date' => 'Publish Date', 'is_published' => 'Status'),
        'fields' => array_merge(array(
            'blog_title'   => array('label' => 'Blog Title', 'type' => 'text', 'rules' => 'required|max_length[255]'),
            'category_id'  => array('label' => 'Category', 'type' => 'select', 'source' => array('categories', array('type' => 'blog')), 'col' => 6),
            'author'       => array('label' => 'Author', 'type' => 'text', 'rules' => 'max_length[100]', 'default' => 'Admin', 'col' => 6),
            'publish_date' => array('label' => 'Publish Date', 'type' => 'datetime', 'col' => 6, 'help' => 'A future date keeps the post hidden until then.'),
            'tags'         => array('label' => 'Tags', 'type' => 'text', 'rules' => 'max_length[500]', 'col' => 6, 'help' => 'Separate with commas.'),
            'image'        => array('label' => 'Blog Image', 'type' => 'image', 'dir' => 'blog', 'required' => TRUE),
            'excerpt'      => array('label' => 'Short Description', 'type' => 'textarea', 'rules' => 'max_length[600]', 'help' => 'Shown on listing cards. Leave empty to use the start of the content.'),
            'Blog_content' => array('label' => 'Blog Content', 'type' => 'editor', 'rules' => 'required'),
            'is_published' => $published,
        ), $seo),
    ),

    'blog_categories' => array(
        'table' => 'categories', 'title' => 'Blog Categories', 'singular' => 'Blog Category', 'where' => array('type' => 'blog'), 'name_field' => 'name',
        'columns' => array('name' => 'Name', 'slug' => 'Slug', 'sort_order' => 'Order', 'is_published' => 'Status'),
        'fields' => array(
            'name' => array('label' => 'Category Name', 'type' => 'text', 'rules' => 'required|max_length[120]'),
            'slug' => array('label' => 'URL Slug', 'type' => 'slug', 'from' => 'name'),
            'sort_order' => $order, 'is_published' => $published,
        ),
    ),

    'projects' => array(
        'table' => 'projects', 'title' => 'Projects', 'singular' => 'Project', 'order' => array('sort_order' => 'ASC', 'id' => 'DESC'),
        'view_url' => 'project_details/{id}', 'name_field' => 'title',
        'columns' => array('image' => 'Image', 'title' => 'Project Title', 'project_type' => 'Type', 'category_id' => 'Category', 'technologies' => 'Technologies', 'sort_order' => 'Portfolio Order', 'is_published' => 'Status'),
        'fields' => array(
            'title'        => array('label' => 'Project Title', 'type' => 'text', 'rules' => 'required|max_length[255]'),
            'project_type' => array('label' => 'Project Type', 'type' => 'select', 'options' => array('Web' => 'Web', 'App' => 'App'), 'rules' => 'required', 'col' => 6),
            'category_id'  => array('label' => 'Category', 'type' => 'select', 'source' => array('categories', array('type' => 'project')), 'col' => 6),
            'technologies' => array('label' => 'Technologies', 'type' => 'text', 'rules' => 'max_length[500]', 'col' => 6, 'help' => 'Separate with commas, e.g. PHP, MySQL, React'),
            'client_name'  => array('label' => 'Client Name', 'type' => 'text', 'rules' => 'max_length[150]', 'col' => 6),
            'website_url'  => array('label' => 'Website URL', 'type' => 'url', 'rules' => 'max_length[500]', 'col' => 6),
            'app_url'      => array('label' => 'App / Play Store URL', 'type' => 'url', 'rules' => 'max_length[500]', 'col' => 6),
            'image'        => array('label' => 'Project Image', 'type' => 'image', 'dir' => 'project', 'required' => TRUE),
            'description'  => array('label' => 'Short Description', 'type' => 'textarea', 'rules' => 'required|max_length[1000]'),
            'details'      => array('label' => 'Project Details', 'type' => 'editor'),
            'sort_order'   => array('label' => 'Portfolio Display Order', 'type' => 'number', 'col' => 6, 'help' => 'Lower numbers appear first on the public portfolio.'),
            'show_on_home' => array('label' => 'Show on home page', 'type' => 'checkbox', 'default' => 1, 'col' => 6),
            'is_published' => $published,
        ),
    ),

    'project_categories' => array(
        'table' => 'categories', 'title' => 'Project Categories', 'singular' => 'Project Category', 'where' => array('type' => 'project'), 'name_field' => 'name',
        'columns' => array('name' => 'Name', 'slug' => 'Slug', 'sort_order' => 'Order', 'is_published' => 'Status'),
        'fields' => array(
            'name' => array('label' => 'Category Name', 'type' => 'text', 'rules' => 'required|max_length[120]'),
            'slug' => array('label' => 'URL Slug', 'type' => 'slug', 'from' => 'name'),
            'sort_order' => $order, 'is_published' => $published,
        ),
    ),

    'team' => array(
        'table' => 'team', 'title' => 'Team Members', 'singular' => 'Team Member', 'view_url' => 'team_details/{id}', 'name_field' => 'name',
        'columns' => array('image' => 'Image', 'name' => 'Name', 'role' => 'Designation', 'skills' => 'Skills', 'sort_order' => 'Order', 'is_published' => 'Status'),
        'fields' => array(
            'name'        => array('label' => 'Full Name', 'type' => 'text', 'rules' => 'required|max_length[255]', 'col' => 6),
            'role'        => array('label' => 'Designation', 'type' => 'text', 'rules' => 'required|max_length[255]', 'col' => 6),
            'image'       => array('label' => 'Photo', 'type' => 'image', 'dir' => 'team', 'required' => TRUE),
            'skills'      => array('label' => 'Skills', 'type' => 'text', 'rules' => 'required|max_length[1000]', 'help' => 'Separate with commas.'),
            'description' => array('label' => 'Profile', 'type' => 'textarea', 'rules' => 'required|max_length[4000]'),
            'linkedin'    => array('label' => 'LinkedIn URL', 'type' => 'url', 'rules' => 'max_length[500]', 'col' => 6),
            'facebook'    => array('label' => 'Facebook URL', 'type' => 'url', 'rules' => 'max_length[500]', 'col' => 6),
            'twitter'     => array('label' => 'Twitter / X URL', 'type' => 'url', 'rules' => 'max_length[500]', 'col' => 6),
            'instagram'   => array('label' => 'Instagram URL', 'type' => 'url', 'rules' => 'max_length[500]', 'col' => 6),
            'pinterest'   => array('label' => 'Pinterest URL', 'type' => 'url', 'rules' => 'max_length[500]', 'col' => 6),
            'sort_order'  => $order, 'is_published' => $team_published,
        ),
    ),

    'faq' => array(
        'table' => 'faq', 'title' => 'FAQs', 'singular' => 'FAQ', 'name_field' => 'question',
        'columns' => array('question' => 'Question', 'answer' => 'Answer', 'service_id' => 'Shown On', 'sort_order' => 'Order', 'is_published' => 'Status'),
        'fields' => array(
            'question'   => array('label' => 'Question', 'type' => 'text', 'rules' => 'required|max_length[500]'),
            'answer'     => array('label' => 'Answer', 'type' => 'textarea', 'rules' => 'required|max_length[4000]'),
            'service_id' => array('label' => 'Show On', 'type' => 'select', 'source' => array('services', array()), 'empty' => 'Main FAQ page', 'col' => 6),
            'sort_order' => $order, 'is_published' => $published,
        ),
    ),

    'services' => array(
        'table' => 'services', 'title' => 'Services', 'singular' => 'Service', 'view_url' => 'service/{slug}', 'name_field' => 'title',
        'columns' => array('card_image' => 'Image', 'title' => 'Title', 'slug' => 'Slug', 'sort_order' => 'Order', 'is_published' => 'Status'),
        'fields' => array_merge(array(
            'title'        => array('label' => 'Service Title', 'type' => 'text', 'rules' => 'required|max_length[150]', 'col' => 6),
            'slug'         => array('label' => 'URL Slug', 'type' => 'slug', 'from' => 'title', 'col' => 6),
            'icon'         => array('label' => 'Slider Icon', 'type' => 'select', 'options' => $icons, 'col' => 6),
            'card_icon'    => array('label' => 'Card Icon', 'type' => 'select', 'options' => $icons, 'col' => 6),
            'short_text'   => array('label' => 'Short Description', 'type' => 'textarea', 'rules' => 'required|max_length[600]'),
            'card_image'   => array('label' => 'Card Image', 'type' => 'image', 'dir' => 'services', 'required' => TRUE),
            'detail_image' => array('label' => 'Detail Page Banner', 'type' => 'image', 'dir' => 'services'),
            'intro'        => array('label' => 'Introduction', 'type' => 'textarea', 'rules' => 'max_length[3000]'),
            'body'         => array('label' => 'More Details', 'type' => 'textarea', 'rules' => 'max_length[6000]', 'help' => 'Leave a blank line between paragraphs.'),
            'points'       => array('label' => 'Key Points', 'type' => 'textarea', 'help' => 'One point per line.'),
            'image_section_title' => array('label' => 'Image Section Heading', 'type' => 'text', 'rules' => 'max_length[150]', 'help' => 'Optional heading shown above the service images.'),
            'box1_title'   => array('label' => 'Highlight 1 Title', 'type' => 'text', 'rules' => 'max_length[150]', 'col' => 6),
            'box2_title'   => array('label' => 'Highlight 2 Title', 'type' => 'text', 'rules' => 'max_length[150]', 'col' => 6),
            'box1_text'    => array('label' => 'Highlight 1 Text', 'type' => 'textarea', 'col' => 6),
            'box2_text'    => array('label' => 'Highlight 2 Text', 'type' => 'textarea', 'col' => 6),
            'sort_order'   => $order, 'is_published' => $published,
        ), $seo),
    ),

    'testimonials' => array(
        'table' => 'testimonials', 'title' => 'Testimonials', 'singular' => 'Testimonial', 'name_field' => 'name',
        'columns' => array('name' => 'Name', 'designation' => 'Location', 'rating' => 'Rating', 'is_published' => 'Status'),
        'fields' => array(
            'name'        => array('label' => 'Client Name', 'type' => 'text', 'rules' => 'required|max_length[150]', 'col' => 6),
            'designation' => array('label' => 'Location (optional, city only)', 'type' => 'text', 'rules' => 'max_length[200]', 'col' => 6),
            'message'     => array('label' => 'Testimonial', 'type' => 'textarea', 'rules' => 'required|max_length[2000]'),
            'rating'      => array('label' => 'Stars', 'type' => 'select', 'options' => array(5 => '5', 4 => '4', 3 => '3', 2 => '2', 1 => '1'), 'rules' => 'required', 'col' => 6),
            'sort_order'  => $order, 'is_published' => $published,
        ),
    ),

    'counters' => array(
        'table' => 'counters', 'title' => 'Counters & Progress Bars', 'singular' => 'Counter', 'name_field' => 'label',
        'columns' => array('section' => 'Section', 'label' => 'Label', 'value' => 'Value', 'suffix' => 'Suffix', 'sort_order' => 'Order', 'is_published' => 'Status'),
        'fields' => array(
            'section' => array('label' => 'Where it appears', 'type' => 'select', 'options' => array('home' => 'Home page counters', 'about' => 'About page counters', 'progress' => 'Why Choose Us progress bars (%)'), 'rules' => 'required'),
            'label'   => array('label' => 'Label', 'type' => 'text', 'rules' => 'required|max_length[150]'),
            'value'   => array('label' => 'Value', 'type' => 'number', 'rules' => 'required', 'col' => 6),
            'suffix'  => array('label' => 'Suffix', 'type' => 'text', 'rules' => 'max_length[10]', 'col' => 6, 'help' => 'e.g. +, k, %'),
            'icon'    => array('label' => 'Icon', 'type' => 'select', 'options' => $icons),
            'sort_order' => $order, 'is_published' => $published,
        ),
    ),

    'process' => array(
        'table' => 'process_steps', 'title' => 'Working Process', 'singular' => 'Process Step', 'name_field' => 'title',
        'columns' => array('title' => 'Title', 'description' => 'Description', 'sort_order' => 'Order', 'is_published' => 'Status'),
        'fields' => array(
            'title'       => array('label' => 'Title', 'type' => 'text', 'rules' => 'required|max_length[150]'),
            'description' => array('label' => 'Description', 'type' => 'textarea', 'rules' => 'required|max_length[600]'),
            'icon'        => array('label' => 'Icon', 'type' => 'select', 'options' => $icons),
            'sort_order'  => $order, 'is_published' => $published,
        ),
    ),

    'marquee' => array(
        'table' => 'marquee_items', 'title' => 'Sliding Text', 'singular' => 'Sliding Text', 'name_field' => 'title',
        'columns' => array('title' => 'Text', 'sort_order' => 'Order', 'is_published' => 'Status'),
        'fields' => array('title' => array('label' => 'Text', 'type' => 'text', 'rules' => 'required|max_length[100]'), 'sort_order' => $order, 'is_published' => $published),
    ),

    'tech' => array(
        'table' => 'tech_items', 'title' => 'Tech Stack', 'singular' => 'Technology', 'name_field' => 'name',
        'columns' => array('image' => 'Logo', 'name' => 'Name', 'group_name' => 'Group', 'sort_order' => 'Order', 'is_published' => 'Status'),
        'fields' => array(
            'name'       => array('label' => 'Name', 'type' => 'text', 'rules' => 'required|max_length[100]', 'col' => 6),
            'group_name' => array('label' => 'Group (tab)', 'type' => 'text', 'rules' => 'required|max_length[60]', 'col' => 6, 'suggest' => 'group_name'),
            'image'      => array('label' => 'Logo', 'type' => 'image', 'dir' => 'tech', 'required' => TRUE),
            'sort_order' => $order, 'is_published' => $published,
        ),
    ),

    'pages' => array(
        'table' => 'cms_pages', 'title' => 'Content Pages', 'singular' => 'Page', 'view_url' => 'page/{slug}', 'name_field' => 'title',
        'protected_slugs' => array('privacy-policy', 'terms-of-service'),
        'columns' => array('title' => 'Title', 'slug' => 'Slug', 'updated_at' => 'Last Updated', 'is_published' => 'Status'),
        'fields' => array_merge(array(
            'title'   => array('label' => 'Heading', 'type' => 'text', 'rules' => 'required|max_length[255]', 'col' => 6),
            'slug'    => array('label' => 'URL Slug', 'type' => 'slug', 'from' => 'title', 'col' => 6),
            'content' => array('label' => 'Content', 'type' => 'editor', 'rules' => 'required'),
            'sort_order' => $order, 'is_published' => $published,
        ), $seo),
    ),

    'seo' => array(
        'table' => 'pages', 'title' => 'Page Meta Tags', 'singular' => 'Page Meta', 'name_field' => 'page_name',
        'no_create' => TRUE, 'no_delete' => TRUE, 'order' => array('id' => 'ASC'),
        'columns' => array('page_name' => 'Page', 'meta_title' => 'Meta Title', 'meta_description' => 'Meta Description'),
        'fields' => $seo,
    ),
);

/* Website Settings screen: group => key => field */
$t = function ($label, $type = 'text', $extra = array()) {
    return array_merge(array('label' => $label, 'type' => $type), $extra);
};
$img = function ($label) {
    return array('label' => $label, 'type' => 'image', 'dir' => 'site');
};

$config['site_settings'] = array(
    'general' => array('title' => 'General & Contact', 'fields' => array(
        'site_name' => $t('Website Name', 'text', array('rules' => 'required')), 'logo' => $img('Logo'), 'favicon' => $img('Favicon'),
        'welcome_text' => $t('Top Bar Welcome Text'), 'email' => $t('Email', 'email'), 'phone' => $t('Phone'), 'whatsapp_number' => $t('WhatsApp Number with country code (leave empty to use Phone)'), 'address' => $t('Address', 'textarea'),
        'map_embed_url' => $t('Google Map Embed URL', 'url'),
        'social_linkedin' => $t('LinkedIn URL', 'url'), 'social_instagram' => $t('Instagram URL', 'url'), 'social_facebook' => $t('Facebook URL', 'url'), 'social_twitter' => $t('Twitter / X URL', 'url'),
        'sidebar_about' => $t('Side Panel "About Us" Text', 'textarea'), 'footer_about' => $t('Footer Text', 'textarea'), 'copyright' => $t('Copyright Line'),
    )),
    'home' => array('title' => 'Home Banner', 'fields' => array(
        'hero_subtitle' => $t('Small Heading'), 'hero_title' => $t('Main Heading'), 'hero_highlight' => $t('Highlighted Words'),
        'hero_text' => $t('Text', 'textarea'), 'hero_video' => $t('Banner Background Video (MP4 file path or direct .mp4 link; leave empty to use the Banner Image with slow motion)'),
        'hero_image' => $img('Banner Image'), 'video_url' => $t('About Section Video URL (the play button shows only when filled)', 'url'),
    )),
    'about' => array('title' => 'About Section', 'fields' => array(
        'about_title' => $t('Heading'), 'about_highlight' => $t('Highlighted Words'), 'about_text' => $t('Text', 'textarea'),
        'about_point1_title' => $t('Point 1 Title'), 'about_point1_text' => $t('Point 1 Text', 'textarea'),
        'about_point2_title' => $t('Point 2 Title'), 'about_point2_text' => $t('Point 2 Text', 'textarea'),
        'founder_name' => $t('Founder Name'), 'founder_title' => $t('Founder Designation'), 'founder_image' => $img('Founder Photo'), 'founder_signature' => $img('Signature'),
        'about_image1' => $img('Image 1'), 'about_image2' => $img('Image 2'),
        'clients_count' => $t('Clients Number', 'number'), 'clients_suffix' => $t('Clients Suffix'), 'clients_label' => $t('Clients Label'),
        'experience_years' => $t('Years of Experience', 'number'), 'experience_label' => $t('Experience Label'),
    )),
    'why' => array('title' => 'Why Choose Us', 'fields' => array(
        'why_title' => $t('Heading'), 'why_highlight' => $t('Highlighted Words'), 'why_text' => $t('Text', 'textarea'),
        'why_image1' => $img('Image 1'), 'why_image2' => $img('Image 2'), 'why_badge' => $t('Badge Text'),
        'active_clients' => $t('Happy Clients', 'number'), 'active_clients_suffix' => $t('Happy Clients Suffix'), 'active_clients_label' => $t('Happy Clients Label'),
    )),
    'sections' => array('title' => 'Other Sections', 'fields' => array(
        'cta_title' => $t('Home Enquiry Heading'), 'cta_highlight' => $t('Home Enquiry Highlighted Word'), 'cta_text' => $t('Home Enquiry Text', 'textarea'), 'cta_image' => $img('Home Enquiry Image'),
        'conversation_text' => $t('Services Page "Get In Touch" Text', 'textarea'), 'getstarted_text' => $t('Service Sidebar "Get Started" Text', 'textarea'),
        'newsletter_title' => $t('Newsletter Heading'), 'newsletter_text' => $t('Newsletter Text', 'textarea'),
        'author_quote' => $t('Blog Quote', 'textarea'), 'author_name' => $t('Blog Quote Author'),
        'contact_success_message' => $t('Contact Form Success Message', 'textarea'),
        'comments_require_approval' => $t('Hold new blog comments for approval', 'checkbox'),
        'home_projects_limit' => $t('Project cards on Home page (3 to 48)', 'number'),
        'testimonials_note' => $t('Small note under Testimonials (for example "Sample reviews for demonstration."; leave empty once the reviews are verified customer feedback)'),
        'projects_page_limit' => $t('Project cards loaded at a time on Portfolio page while scrolling (3 to 48)', 'number'),
    )),
);
