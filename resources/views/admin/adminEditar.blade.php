@extends('template.main')

@section('title')
  Home
@endsection
        
@section('content')
        
        <link rel="stylesheet" type ="text/css" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css">
        
        <div class="col-md-6 col-md-offser-3" style="margin-left: 250px">
        <div class="panel panel-default">
            
            <div class="panel-heading panel-heading-custom">
            <center>
       <h4 class="panel-title">Editar Perfil</h4>
                </center>
        </div>
            <div class="panel-body">
                
         {!! Form::model($user, array('route' => ['cargarAdministrador', $user->id], 'method' => 'PUT')) !!}
       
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
         <a href="{{ url('/admin/user') }}" class="btn btn-primary btn-default">Regresar</a>
        
                        
        </center>
               
    </div>
{!! Form::close() !!}

            </div>
            </div>
            </div>
            
        </div>
        
    
  <script type="text/javascript" src="{{ asset('plugins/jquery/js/jquery-3.3.1.js') }}"></script>
  <script type="text/javascript" src="{{ asset('plugins/bootstrap/js/bootstrap.js') }}"></script>
@endsection

@section('registrarDocente')
  {{ route('crearD')}}
@endsection

@section('perfilEditar')
  {{ route('editarA', Auth::user()->id) }}
@endsection