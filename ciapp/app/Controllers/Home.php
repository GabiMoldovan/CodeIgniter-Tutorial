<?php

namespace App\Controllers;

use Config\Services;

class Home extends BaseController
{
    public function index(): string
    {
        // $this->sendTestEmail();

        if(session("magicLogin") )
        {
            return redirect()->to("set-password")->with("message", "Please change your password");
        }

        return view('Home/index');
    }

    public function sendTestEmail()
    {
        $email = Services::email();

        $email->setTo("moldovan.gabi75@gmail.com");
        $email->setSubject("Test Email");
        $email->setMessage("Hi from <i>CodeIgniter</i>");

        if($email->send())
        {
            echo "Email sent";
        }
        else
        {
            echo "Email not sent";
        }
    }

}
