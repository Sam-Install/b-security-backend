<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Models\Contact;
use App\Mail\ContactEmail;


class ContactController extends Controller
{
      

      public function store(Request $request) {

             
           $validator = Validator::make($request->all(), [

               'name' => 'required|string|max:255',
               'email' => 'required|string|max:255',
               'phone' => 'required|string|max:255',
                'message' => 'required|string|max:255',
              
                 
           ]);


            if ($validator->fails()) {

                 return response()->json([

                     'status' => false,
                     'errors' => $validator->errors()

                 ]);
            }


             $contact = Contact::create($request->only('name', 'email', 'phone', 'message'));


              $mailData = [

          
           'name' => $request->name,
           'email' => $request->email,
           'phone' => $request->phone,
           'message' => $request->message,

      ];


       Mail::to('samielDev25@outlook.com')->send(new ContactEmail($mailData));



             return response()->json([

                  'status' => true,
                   'message' => 'Thank You! Your message has successfully been sent',
                   'data' => $contact
             ]);
      }

     
}
