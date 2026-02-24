<?php 

namespace App\Policies; 

class CertificatePolicy extends BasePolicy 

{ 
    public function __construct() { 
        parent::__construct('certificates'); 
        } 
        }
