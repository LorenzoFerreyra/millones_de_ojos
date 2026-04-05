@extends('layouts.app')

@section('title', 'HOME')

@section('content')
<div class="container-fluid">
    <div class="container">

       

      <h3 style="font-family: 'Coming Soon';font-size: 4vw;text-align: center">Sacar belleza de este caos es virtud</h3>
      <p style="font-family: 'Coming Soon';font-size: 3vw;text-align: center">Gustavo cerati</p>
      
      <div class="row" style="padding-top: 50pt">
        <div class="col-xs-12 label label-default" style="font-size: 20px; margin-bottom: 3px; padding: 15px 0 15px 0">
            <a href="{{URL::to('temas')}}" style="color: white">TEMAS</a>
        </div>
        <div class="col-xs-12 label label-default" style="font-size: 20px; margin-bottom: 3px; padding: 15px 0 15px 0">
            <a href="" style="color: white">POL&Iacute;TICOS</a>
        </div>
          <div class="col-xs-12 label label-default" style="font-size: 20px; padding: 15px 0 15px 0">
              <a href="" style="color: white">PROYECTOS</a>
          </div>
          
      </div>
    </div>
</div>


@endsection