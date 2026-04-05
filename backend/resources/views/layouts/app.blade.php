<!doctype html>
<html lang="es-AR" xmlns="http://www.w3.org/1999/xhtml">
  <head>
    <title>80 m - @yield('title')</title>
    <meta http-equiv="Content-Type" content="text/html; ISO-8859-1"/>
    <meta charset="utf-8"/>
    <meta http-equiv="content-language" content="es-ES"/>
    <META NAME="AUTHOR" CONTENT="Asegurateonline.com"/>
    <META NAME="DESCRIPTION" CONTENT="Asistencia al viajero, seguros para viaje Assist card, Coris, Universal Assistance, Travel Ace y Axa Assistance"/>
    <META NAME="KEYWORDS" CONTENT="Asistencia al viajero,seguro de viaje barato,Assistcard,Axa assistance,Coris,Universal Assistance,Travel Ace"/>
    <META NAME="Resource-type" CONTENT="Document"/>
    <META NAME="DateCreated" CONTENT="Mon, 10 August 2015 04:19:00 GMT+1"/>
    <META NAME="Revisit-after" CONTENT="1 days"/>
    <META NAME="robots" content="ALL"/>
		
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
		
    <meta name="viewport" content="width=device-width"/>
    
    <link href=' http://fonts.googleapis.com/css?family=Coming+Soon' rel='stylesheet' type='text/css'>
    <link href=' http://fonts.googleapis.com/css?family=Arvo' rel='stylesheet' type='text/css'>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/3.5.2/animate.min.css">

         
    <link href="//netdna.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.css" rel="stylesheet">
        <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

    <!-- Optional theme -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap-theme.min.css" integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">

    <!-- Latest compiled and minified JavaScript -->
    <script   src="https://code.jquery.com/jquery-3.1.1.min.js"   integrity="sha256-hVVnYaiADRTO2PzUGmuLJr8BLUSjGIZsDYGmIJLv2b8="   crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>

<style>
body{
    /*color: #FFF;*/
}
.page-bg
{
    background: url( '{{ URL::asset("images/Van_Gogh-Starry_Night.jpg") }}' ) center center fixed;
    -webkit-background-size: 100% auto;
    -moz-background-size: 100% auto;
    -o-background-size: 100% auto;
    background-size: 100% auto;

    -webkit-filter: blur(15px);
    -moz-filter: blur(15px);
    -o-filter: blur(15px);
    -ms-filter: blur(15px);
    filter: blur(15px);
    position:fixed;
    width:100%;
    height:100%;
    top:0;
    left:0;
    z-index:-1;
    opacity: 0.5;
    filter:alpha(opacity=50);
}
</style>
  </head>
  <body >
       <div class="page-header" style="padding-bottom: 100pt;border-bottom:none; text-align: center" >
          <h1 style="font-family: 'arvo'">@yield('title')</h1>
      </div>
    <div class="container">
        @yield('content')
    </div>
    <div class="page-bg"></div>
  </body>
</html>
