<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductosImport;


class ProductosController extends Controller
{
    //
    public function index(Request $request)
    {
    //dd($request);
      $nombre=$request->get('nombre');
      $marca=$request->get('marca');
      if($nombre==null and $marca==null){
      $productos=DB::table('productos')->paginate(8);
      //dd($productos);
      return view('productos.index',compact('productos'));


  }

  if($nombre!=null and $marca==null){
  	
  	  $cantidad=DB::table('productos')->orwhere('nombre','=',$nombre)->orwhere('nombre','like','%'.$nombre)->orWhere('nombre','like','%'.$nombre.'%')->orWhere('nombre','like',$nombre.'%')->count();
  	  //dd($cantidad);
  	  if($cantidad==0){
  	  	return view('productos.no_encontrado');
  	  }
      $productos=DB::table('productos')->orwhere('nombre','=',$nombre)->orwhere('nombre','like','%'.$nombre)->orWhere('nombre','like','%'.$nombre.'%')->orWhere('nombre','like',$nombre.'%')->paginate($cantidad);

      return view('productos.index',compact('productos'));

      
  }
  if($nombre==null and $marca!=null){
  	  $cantidad= DB::table('productos')->where('marca','=',$marca)->count();
  	  //dd($cantidad);
  	   if($cantidad==0){
  	  	return view('productos.no_encontrado');
  	  }
      $productos=DB::table('productos')->where('marca','=',$marca)->paginate($cantidad);
      return view('productos.index',compact('productos'));

      
  }
  if($nombre!=null and $marca!=null){
  $cantidad=DB::table('productos')->where('nombre','like','%'.$nombre.'%')->where('marca','=',$marca)->count();
  //dd($cantidad);
   if($cantidad==0){
  	  	return view('productos.no_encontrado');
  	  }
  $productos=DB::table('productos')->where('nombre','like','%'.$nombre.'%')->where('marca','=',$marca)->paginate($cantidad);
    return view('productos.index',compact('productos'));
    }
}

		public function no_encontrado(){
			return view('productos.no_encontrado');
		}


		public function importExcel(Request $request)
		{
			$file=$request->file('file');
			Excel::import(new ProductosImport, $file);

			return back()->with('message','Importación de Productos Completada');
		}

}
