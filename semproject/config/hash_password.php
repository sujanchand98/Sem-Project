
<?php

class HashPassword
{
    public function __construct()
    {
        // Constructor can be left empty or used for setup
    }

    public function make($password, $method)
    {
        switch ($method) {
            case 1: // MD5
                return md5($password);

            case 2: // SHA1
                return sha1($password);

            case 3: // SHA256
                return hash('sha256', $password);

            case 4: // SHA512
                return hash('sha512', $password);

            default:
                throw new Exception("Invalid hashing method selected.");
        }
    }
}


