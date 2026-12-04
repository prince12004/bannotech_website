<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login_model extends CI_Model
{
    const MAX_ATTEMPTS = 5;
    const LOCK_MINUTES = 15;
    const REMEMBER_COOKIE = 'bt_remember';
    const REMEMBER_DAYS = 30;

    public function activeAdmin($id)
    {
        return $this->db->get_where('tbl_login', array('id' => (int) $id, 'status' => 1))->row();
    }

    public function isLocked($email, $ip)
    {
        $since = date('Y-m-d H:i:s', time() - self::LOCK_MINUTES * 60);
        return $this->db->where(array('email' => $email, 'ip_address' => $ip))->where('attempted_at >', $since)
            ->count_all_results('login_attempts') >= self::MAX_ATTEMPTS;
    }

    public function checkLogin($email, $password)
    {
        $user = $this->db->get_where('tbl_login', array('email' => $email, 'status' => 1))->row();

        if ( ! $user || ! password_verify($password, $user->password)) {
            $this->db->insert('login_attempts', array('email' => $email, 'ip_address' => $this->input->ip_address(), 'attempted_at' => date('Y-m-d H:i:s')));
            return FALSE;
        }

        $this->db->delete('login_attempts', array('email' => $email, 'ip_address' => $this->input->ip_address()));
        $this->db->where('id', $user->id)->update('tbl_login', array('last_login' => date('Y-m-d H:i:s'), 'last_ip' => $this->input->ip_address()));
        $this->startSession($user);
        return $user;
    }

    /** Fingerprint of the password hash, kept in the session. */
    public function stamp($password_hash)
    {
        return hash('sha256', $password_hash);
    }

    private function startSession($user)
    {
        $this->session->sess_regenerate(TRUE); // prevent session fixation
        $this->session->set_userdata(array(
            'admin_id' => $user->id, 'user_id' => $user->user_id, 'admin_name' => $user->name,
            'admin_email' => $user->email, 'admin_role' => $user->role, 'admin_login' => TRUE,
            'admin_stamp' => $this->stamp($user->password),
        ));
    }

    private function rememberCookie($value, $expires)
    {
        setcookie(self::REMEMBER_COOKIE, $value, array(
            'expires' => $expires, 'path' => config_item('cookie_path'), 'secure' => is_https(), 'httponly' => TRUE, 'samesite' => 'Lax',
        ));
    }

    public function remember($user_id)
    {
        $token = bin2hex(random_bytes(32));
        $expires = time() + self::REMEMBER_DAYS * 86400;
        $this->db->where('id', $user_id)->update('tbl_login', array('remember_token' => hash('sha256', $token), 'remember_expires' => date('Y-m-d H:i:s', $expires)));
        $this->rememberCookie($user_id.':'.$token, $expires);
    }

    public function forget($user_id)
    {
        if ($user_id) {
            $this->db->where('id', (int) $user_id)->update('tbl_login', array('remember_token' => NULL, 'remember_expires' => NULL));
        }
        $this->rememberCookie('', time() - 3600);
    }

    public function restoreRemembered()
    {
        $cookie = (string) $this->input->cookie(self::REMEMBER_COOKIE);
        if (strpos($cookie, ':') === FALSE) {
            return FALSE;
        }
        list($id, $token) = explode(':', $cookie, 2);
        $user = $this->activeAdmin($id);
        if ( ! $user || ! $user->remember_token || strtotime($user->remember_expires) < time()
            || ! hash_equals($user->remember_token, hash('sha256', $token))) {
            return FALSE;
        }
        $this->startSession($user);
        return TRUE;
    }
}
