<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'welcome';
$route['404_override'] = 'welcome/not_found';
$route['translate_uri_dashes'] = FALSE;

// Public pages
$route['index'] = 'welcome/index';
$route['about'] = 'welcome/about';
$route['blog'] = 'welcome/blog';
$route['blog_details/(:num)'] = 'welcome/blog_details/$1';
$route['faq'] = 'welcome/faq';
$route['contact'] = 'welcome/contact';
$route['subscribe'] = 'welcome/subscribe';
$route['projects'] = 'welcome/projects';
$route['project_details/(:num)'] = 'welcome/project_details/$1';
$route['team'] = 'welcome/team';
$route['team_details/(:num)'] = 'welcome/team_details/$1';
$route['services'] = 'welcome/services';
$route['(web_development|app_devlopment|software_development|ui_ux_design|software_testing|api_integration)'] = 'welcome/service/$1';
$route['service/(:any)'] = 'welcome/service/$1';
$route['privacy-policy'] = 'welcome/page/privacy-policy';
$route['terms-of-service'] = 'welcome/page/terms-of-service';
$route['page/(:any)'] = 'welcome/page/$1';
$route['welcome/addBlogComment'] = 'welcome/addBlogComment';

// Admin
$route['admin'] = 'admin/dashboard';
$route['Admin_login'] = 'admin_login/index';
// Old admin addresses kept working
$route['admin/bloglist'] = 'admin/manage/blog';
$route['admin/addBlog'] = 'admin/create/blog';
$route['admin/faqlist'] = 'admin/manage/faq';
$route['admin/addFaq'] = 'admin/create/faq';
$route['admin/teamlist'] = 'admin/manage/team';
$route['admin/addTeam'] = 'admin/create/team';
$route['admin/project'] = 'admin/manage/projects';
$route['admin/addProject'] = 'admin/create/projects';
$route['admin/contactus'] = 'admin/inquiries';
$route['admin/blog_comments'] = 'admin/comments';
$route['admin/meta'] = 'admin/manage/seo';
