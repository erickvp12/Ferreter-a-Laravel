

<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ" crossorigin="anonymous"> 
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">





<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-header">{{ __('Lista Productos') }}</div>
          <div class="card-body"> <!--Para hacer buscadores-->
         {{ Form::open(['route' => 'productos.index', 'method'=>'GET','class'=>'form-inline pull-right'])}}
          <div class="form-group">
            {{Form::text('nombre',null,['class'=>'form-control','placeholder' => 'Nombre Producto'])}}
          </div>
          <!--{{ Form::open(['route' => 'productos.index', 'method'=>'GET','class'=>'form-inline pull-right'])}}
          <div class="form-group">
            {{Form::text('marca',null,['class'=>'form-control','placeholder' => 'Marca'])}}
          </div>-->
          {{ Form::open(['route' => 'productos.index', 'method'=>'GET','class'=>'form-inline pull-right'])}}
          <div class="form-group">
          {{Form::select('marca', ['ABB' => 'ABB', 'ARI' => 'ARI', 'BTI' => 'BTI','BYP'=>'BYP','CALL'=> 'CALL','CCE'=>'CCE','CON'=>'CON', 'DIF'=>'DIF','DNA'=>'DNA','DRH'=>'DRH','EKO'=>'EKO','ELE'=>'ELE','FEG'=>'FEG','GEN'=>'GEN','GEW'=>'GEW','GRA'=>'GRA','HAB'=>'HAB','ILU'=>'ILU','KER'=>'KER','LEG'=>'LEG','MAR'=>'MAR','MEC'=>'MEC','OCE'=>'OCE','OSR'=>'OSR','PHI'=>'PHI','RHO'=>'RHO','ROB'=>'ROB','ROK'=>'ROK','ROL'=>'ROL','SAI'=>'SAI','SCA'=>'SCA','SIC'=>'SIC','TUB'=>'TUB','VAP'=>'VAP'], null, ['class'=>'form-control','placeholder' => 'Marca.'])}}

      </div>
          <div class="form-group">
            <button type="submit" class="btn btn-default">
              <i class="fas fa-search"></i>
            </button>
          </div>
          {{Form::close()}}
    <table class="table table-bordered">

<div class="container p-4">
    <div class="row">
        @foreach ($productos as $producto)
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <a>
                        <b>
                            {{$producto->sku}}
                        </b>
                    </a>
                    <p class="m-2">{{$producto->nombre}}</p>
                    <p class="text-muted">
                    </p>
                    <p class="m-2">{{$producto->marca}}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
{!! $productos->render() !!}


