<?php
class Uploader {
    public static function upload($file) {
        $name = time() . "_" . $file['name'];
        move_uploaded_file($file['tmp_name'], "uploads/" . $name);
        return $name;
    }
}