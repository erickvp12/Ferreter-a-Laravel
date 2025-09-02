<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mail;
use DB;

class MailsController extends Controller
{
    //
    public function create()
    {
    	return view('mails.create');
    }

    public function enviar_email(Request $request){
    	       	  	 $data=(['nombre'=> $request->nombre, 'email' => $request->email,'descripcion' => $request->descripcion]);
    	 Mail::send('mails.view_email',$data,function($message)
                    {
                        $message->from('leonardo211294@gmail.com');//Aqui deberia ir el email del administrador
                        //https://myaccount.google.com/lesssecureapps  colocar Si, para permitir el acceso de la aplicación y poder enviar emails.
                        $message->subject('Pedido producto Ferreteria');
                        $message->to('erickvalenzuelap@gmail.com');
                    }); 
    	   
      //dd($productos);
      return ('Correo Electronico Enviado');

}
}



