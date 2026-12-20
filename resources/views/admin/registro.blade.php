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
       <h4 class="panel-title">Registrar Docente</h4>
                </center>
        </div>
        
            <div class="panel-body">
                
         {!! Form::open(array('route' => 'registroD' , 'method' => 'POST'))!!}
       
        <div class="row control-group">
        <div class="form-group col-xs-12 floating-label-form-group controls">
            {!! Form::label('Nombre') !!}
            {!! Form::text('name',null, ['class' => 'form-control', 'placeholder' => 'Ingrese su nombre...', 'required']) !!}
            <p class="help-block text-danger"></p>
        </div>
    </div>
    <div class="row control-group">
        <div class="form-group col-xs-12 floating-label-form-group controls">
            {!! Form::label('Email') !!}
            {!! Form::email('email',null, ['class' => 'form-control', 'placeholder' => 'Ingrese el Email...', 'required']) !!}
            <p class="help-block text-danger"></p>
        </div>
    </div>
                
        <div class="row control-group">
        <div class="form-group col-xs-12 floating-label-form-group controls">
            {!! Form::label('Contraseña') !!}
            {!! Form::text('password',null, ['class' => 'form-control', 'placeholder' => 'Ingrese la contraseña...', 'required']) !!}
            <p class="help-block text-danger"></p>
        </div>
    </div>
    <div class="form-group">
        <center>
        {!! Form::submit('Registrar', ['class' => 'btn btn-primary']) !!}
        <a href="{{ URL::previous() }}" class="btn btn-primary btn-default">Regresar</a>
        
                        
        </center>
               
    </div>
{!! Form::close() !!}

            </div>
            </div>
            </div>
            
        </div>
        
@endsection

@section('registrarDocente')
  {{ route('crearD')}}
@endsection

@section('perfilEditar')
  {{ route('editarA', Auth::user()->id) }}
@endsection