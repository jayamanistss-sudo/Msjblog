<?php

namespace App\Http\Controllers;

use App\Models\website_setting;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
    private $Websetting;

    public function __construct()
    {
        $this->Websetting = website_setting::all();
    }

    public function WelcomeMail($email, $name)
    {
        Mail::send('emails.welcome', [
            'email' => $email,
            'name' => $name,
            'websitedata' => $this->Websetting
        ], function ($message) use ($email) {
            $message->to($email)->subject('Welcome');
        });
    }
}
