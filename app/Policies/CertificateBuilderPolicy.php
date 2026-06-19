<?php 

namespace App\Policies; 

class CertificateBuilderPolicy extends BasePolicy 
{ 
    public function __construct() { 
        parent::__construct('certificates'); 
    } 
}
