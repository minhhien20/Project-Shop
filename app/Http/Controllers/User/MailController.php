<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Mail\MailNotify;
use Illuminate\Support\Facades\Mail;
use Exception;

class MailController extends Controller
{
    public function index()
    {
        $data = [
            'subject' => 'Cambo Tutorrial Mail',
            'body' => 'Hello This is my email delivery!'
        ];
        try {
            Mail::to('minhhiencshttp@gmail.com')->send(new MailNotify($data));
            return response()->json(['Great check your email box']);
        } catch (Exception $th) {
            return response()->json([
                'error' => 'Mail not sent',
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
