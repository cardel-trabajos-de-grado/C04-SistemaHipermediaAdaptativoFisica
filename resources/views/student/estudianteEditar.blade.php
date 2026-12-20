<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="_token" content="{{ csrf_token() }}"/>
  <title>Inicio</title>
  <link rel="stylesheet" type="text/css" href="{{ asset('css/index.css') }}">
  <link rel="stylesheet" href="{{ asset('plugins/bootstrap/css/bootstrap.css') }}">
</head>
<body>

   <nav class="navbar navbar-expand-lg navbar-light">
      <div class="container">
        <a class="navbar-brand js-scroll-trigger" href="#page-top">FISIMATICA</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <div class="right">
          <ul class="navbar-nav ml-auto">
            <li class="nav-item mx-0 mx-lg-1">
              <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/logout') }}">Cerrar Sesión</a>
            </li>
              
              
              
          </ul>
        </div>
          
          
          </div>
      </div>
    </nav>
    
    
    
    
    
    <div class="container">
        
        <link rel="stylesheet" type ="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
        
        <div class="col-md-6 col-md-offser-3" style="margin-left: 250px">
        <div class="panel panel-default">
            
            <div class="panel-heading panel-heading-custom">
            <center>
       <h4 class="panel-title">Editar Perfil</h4>
                </center>
        </div>
        
            <div class="panel-body">
                
         {!! Form::model($user, array('route' => ['cargarEstudiante', $user->id], 'method' => 'PUT')) !!}
       
        <div class="row control-group">
        <div class="form-group col-xs-12 floating-label-form-group controls">
            {!! Form::label('Nombre') !!}
            {!! Form::text('name', $user->name, ['class' => 'form-control', 'placeholder' => 'Ingrese su nombre...', 'required']) !!}
            <p class="help-block text-danger"></p>
        </div>
    </div>
    <div class="row control-group">
        <div class="form-group col-xs-12 floating-label-form-group controls">
            {!! Form::label('E-mail') !!}
            {!! Form::email('email', $user->email, ['class' => 'form-control', 'placeholder' => 'Ingrese su email...', 'required']) !!}
            
            <p class="help-block text-danger"></p>
        </div>
    </div>
                
        <div class="row control-group">
        <div class="form-group col-xs-12 floating-label-form-group controls">
            {!! Form::label('Contraseña') !!}
            {!! Form::text('password','', ['class' => 'form-control', 'placeholder' => 'Ingrese su contraseña nueva...', 'required']) !!}
            
            <p class="help-block text-danger"></p>
        </div>
    </div>
    <div class="form-group">
        <center>
        {!! Form::submit('Editar', ['class' => 'btn btn-primary']) !!}
         <a href="{{ url('/student/user') }}" class="btn btn-primary btn-default">Regresar</a>
        
                        
        </center>
               
    </div>
{!! Form::close() !!}

            </div>
            </div>
            </div>
            
        </div>
        
    
  <script type="text/javascript" src="{{ asset('plugins/jquery/js/jquery-3.3.1.js') }}"></script>
  <script type="text/javascript" src="{{ asset('plugins/bootstrap/js/bootstrap.js') }}"></script>
</body>
</html>