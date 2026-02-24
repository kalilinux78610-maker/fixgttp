<?php 

namespace App\Policies; 

class AttendancePolicy extends BasePolicy 
{ 
    public function __construct() 
    { 
        parent::__construct('attendances'); 
        
    }
        
}
