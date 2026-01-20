<?php

class Photo extends Db_object
{
    protected static $db_table = "photos";
    protected static $db_table_fields = array('title', 'description', 'filename', 'type', 'size', 'photos_id');
    public $photos_id;
    public $title;
    public $description;
    public $filename;
    public $type;
    public $size;
    public $error = array();

    public $tmp_path;
    public $upload_directory = "images";
    public $custom_errors = array();
    public $upload_errors_array = array(
        UPLOAD_ERR_OK => "There is no error",
        UPLOAD_ERR_INI_SIZE => "The upload file exceeds the uploads max filesize",
        UPLOAD_ERR_FORM_SIZE => "The uploaded file exceeds the max file size directive",
        UPLOAD_ERR_PARTIAL => "The uploaded file was only partially uploaded.",
        UPLOAD_ERR_NO_FILE => "No file was uploaded",
        UPLOAD_ERR_NO_TMP_DIR => "missing the temporary folder",
        UPLOAD_ERR_CANT_WRITE => "Failed to write file to disk",
        UPLOAD_ERR_EXTENSION => "A PHP extension stopped the file upload",
    );


    //This is passing $_FILES['upload_files] as an argument

    public function set_file($file)
    {
        if (empty($file) || !$file || !is_array($file)) {
            $this->error[] = "There was no file upload here";
            return false;
        } elseif ($file['error'] != 0) {
            $this->error[] = $this->upload_errors_array[$file['error']];
            return false;
        } else {
            $this->filename = basename($file['name']);
            $this->tmp_path = $file['tmp_name'];
            $this->type = $file['type'];
            $this->size = $file['size'];
        }
    }

    public function save()
    {
        if ($this->photos_id) {
            $this->update();
        } else {
            if (!empty($this->error)) {
                return false;
            }
            if (empty($this->filename || empty($this->tmp_path))) {
                $this->error[] = "The file was available";
                return false;
            }

            $target_path = SITE_ROOT . DS . 'admin' . DS . $this->upload_directory . DS . $this->filename;
            if (file_exists($target_path)) {
                $this->error[] = "This file {$this->filename} already exists";
                return false;
            }
            if (move_uploaded_file($this->tmp_path, $target_path)) {
                if ($this->create()) {
                    unset($this->tmp_path);
                    return true;
                }
            } else {
                $this->error[] = "The file directory probably does not have permission";
                return false;
            }
        }
    }
}
