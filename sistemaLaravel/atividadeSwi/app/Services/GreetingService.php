<?php

namespace App\Services;

class GreetingService{

    public function getGreeting(){
        $hour = date('H');

        if($hour < 12){
            return "Bom Dia!";
        } elseif ($hour < 18){
            return "Boa Tarde!";
        } else {
            return "Boa Noite!";
        }
    }
}

?>