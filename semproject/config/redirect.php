<?php

class Rediect {
     public function __construct()
    {
        // Constructor can be left empty or used for setup
    }

    public function goto(string $role) : string {
    
        switch ($_SESSION[$role]) {
            case "admin":
                header("Location: admin/dashboard.php");
                exit();
            case "receiver":
                header("Location: receiver.php");
                exit();
            case "donor":
                header("Location: donor.php");
                exit();
            default:
                header("Location: index.php");
        }
        
    }
}