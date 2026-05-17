<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailController extends Controller
{
   private $controller = null; 

   /**
    * Create a new controller instance.
    *
    * @return void
    */
   public function __construct(Request $request)
   {
      $this->controller = new Controller($request);
      $this->controller->index($request);
   }

   /**
    * Mail send Laravel
    *
    */
   public function mail(Request $request)
   {
      $data = array('name' => "Mundoenverde");

      Mail::send('mail.mail', $data, function($message){
         $message->to('rlopezing@hotmail.com', 'Developer')->subject('Correo de prueba');
         $message->from('ventasproductos3i@gmail.com','Admin');
      });

      echo "Correo electronico enviado, Revise subandeja de entrada.";
   }

   /**
    * Mail send PHP
    *
    */
   public function maila(Request $request)
   {
      $data = [
         "date" => date('d-m-Y h:i:s A'),
         "first_name" => $request->first_name,
         "last_name" => $request->last_name,
         "email" => $request->email,
         "delivery_problem" => "Problemas con el envio -> " . isset($request->delivery_problem) ? "si" : "no",
         "customer_service" => "Problemas con el servicio al cliente -> " . isset($request->customer_service) ? "si" : "no",
         "others_service" => "Problemas con el envio -> " . isset($request->others_service) ? "si" : "no",
         "message" => $request->message
      ];
   }

}
