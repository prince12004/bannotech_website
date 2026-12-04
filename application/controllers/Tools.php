<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Command-line only maintenance commands. */
class Tools extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ( ! is_cli()) {
            show_404();
        }
    }

    /** php index.php tools reset_password admin@gmail.com "NewPassword@123" */
    public function reset_password($email = '', $password = '')
    {
        $email = urldecode($email);
        if ($email === '' || strlen($password) < 8) {
            echo "Usage: php index.php tools reset_password <email> <password of 8+ characters>\n";
            return;
        }
        $this->db->where('email', $email)->update('tbl_login', array(
            'password' => password_hash($password, PASSWORD_DEFAULT), 'remember_token' => NULL, 'remember_expires' => NULL,
        ));
        $found = $this->db->affected_rows() > 0;
        $this->db->delete('login_attempts', array('email' => $email));
        echo $found ? "Password updated.\n" : "No admin with that email.\n";
    }
}
