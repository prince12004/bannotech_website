<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Validates an uploaded image by its real content and stores it under uploads/. */
class Image_upload
{
    const MAX_BYTES = 5242880; // 5 MB

    private $types = array('image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif');
    public $error = '';

    public function provided($field)
    {
        return isset($_FILES[$field]) && $_FILES[$field]['error'] !== UPLOAD_ERR_NO_FILE;
    }

    /** Returns TRUE when the file is acceptable; otherwise sets ->error. */
    public function check($field)
    {
        $this->error = '';
        $file = $_FILES[$field];
        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE || $file['size'] > self::MAX_BYTES) {
            $this->error = 'The image must be 5 MB or smaller.';
        } elseif ($file['error'] !== UPLOAD_ERR_OK || ! is_uploaded_file($file['tmp_name'])) {
            $this->error = 'The image could not be uploaded. Please try again.';
        } elseif ($this->extension($file['tmp_name']) === NULL) {
            $this->error = 'Only JPG, PNG, WEBP and GIF images are allowed.';
        }
        return $this->error === '';
    }

    private function extension($path)
    {
        $info = @getimagesize($path);
        $mime = $info ? $info['mime'] : '';
        return isset($this->types[$mime]) ? $this->types[$mime] : NULL;
    }

    /** Moves a checked file into uploads/<dir>/ and returns its relative path, or FALSE. */
    public function store($field, $dir)
    {
        $relative = 'uploads/'.$dir.'/';
        if ( ! is_dir(FCPATH.$relative) && ! @mkdir(FCPATH.$relative, 0777, TRUE)) {
            $this->error = 'The folder '.$relative.' is not writable.';
            return FALSE;
        }
        $name = bin2hex(random_bytes(10)).'.'.$this->extension($_FILES[$field]['tmp_name']);
        if ( ! @move_uploaded_file($_FILES[$field]['tmp_name'], FCPATH.$relative.$name)) {
            $this->error = 'The folder '.$relative.' is not writable.';
            return FALSE;
        }
        return $relative.$name;
    }
}
