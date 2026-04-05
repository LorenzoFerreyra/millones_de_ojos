@extends('layouts.app')

@section('title', '')

@section('content')

<div id="login-overlay" class="modal-dialog modal-md">
    <div class="modal-content">
        <div class="modal-header">
            <h4 class="modal-title" id="myModalLabel">Ingresar</a>
        </div>
        <div class="modal-body">
            <div class="row">
                <div class="col-xs-12 col-sm-6 pull-right">
                      <h5>Ingreso usando redes sociales</h5>
                        <ul class="list-unstyled list-social">
                            <li>
                                <a href="#" class="btn btn-lg btn-primary btn-block">
                                    <i class="fa fa-google-plus"></i>
                                    <span class="">Google</span>
		                        </a>
                            </li>
                            <li>
                                <a href="#" class="btn btn-lg btn-default btn-block">
                                    <i class="fa fa-facebook"></i>
                                    <span class="">Facebook</span>
		                        </a>
                            </li>
                            <li>
                                <a href="#" class="btn btn-lg btn-default btn-block">
                                    <i class="fa fa-twitter"></i>
                                    <span class="">Twitter</span>
		                        </a>
                            </li>
                        </ul>
                    </div>
                <div class="col-xs-12 col-sm-6">
                    <div class="well">
                        <form role="form" method="POST" action="{{URL::to('perfil')}}">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="username" class="control-label">Username</label>
                                        <input type="text" class="form-control" name="email" value="" required title="username" placeholder="username">
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="form-group">
                                        <label for="password" class="control-label">Password <a href="/sessions/forgot_password">(Olvidaste la clave?)</a></label>
                                        <input type="password" class="form-control" name="password" placeholder="password" value="" required="" title="password">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <h5>Mensaje de errro</h5>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <button type="submit" value="login" name="submit" class="btn btn-success btn-block">Login</button>
                                </div>
                                <div class="col-md-6">
                                    <a href="">Registrar</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                  
                </div>
            </div>
        </div>
    </div>

@endsection