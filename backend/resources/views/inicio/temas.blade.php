@extends('layouts.app')

@section('title', 'TEMAS')

@section('content')
<link href="{{ url ('assets/jqueryLabelauty/jquery-labelauty.css')}}" rel="stylesheet">
<script src="{{ url('assets/jqueryLabelauty/jquery-labelauty.js') }}"></script>


<div class="row" style="padding: 50pt">
    <div class="col-xs-12 col-md-8">
    <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
            <div class="panel panel-default">
              <div class="panel-heading" role="tab" id="headingOne">
                <h4 class="panel-title"  style="text-align: center;font-weight: bold;font-size: 20px; padding: 10px 0 10px 0">
                  <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                      <span >TEMAS</span>
                  </a>
                </h4>
              </div>
              <div id="collapseOne" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                <div class="panel-body">
                    <?php foreach ($temas as $unTema): ?>
                    
                    <input class="unTema" data-id="<?php echo $unTema->id ?>" type="radio" name="radio-input" aria-label="<?php echo $unTema->nombreTema; ?>" data-labelauty="<?php echo $unTema->nombreTema; ?>|<?php echo $unTema->nombreTema; ?>"/>
                    
                    <!--<button type="button" data-id="<?php echo $unTema->id ?>" class="btn btn-default unTema" style="margin: 3px;" ><?php echo $unTema->nombreTema; ?></button>-->
                    <?php endforeach; ?>
                </div>
              </div>
            </div>
            <div class="panel panel-default">
              <div class="panel-heading" role="tab" id="headingTwo">
                <h4 class="panel-title" style="text-align: center;font-weight: bold;font-size: 20px; padding: 10px 0 10px 0">
                  <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    <span>POL&Iacute;TICOS</span>
                  </a>
                </h4>
              </div>
              <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
                <div class="panel-body">
                  Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
                </div>
              </div>
            </div>
            <div class="panel panel-default">
              <div class="panel-heading" role="tab" id="headingThree">
                <h4 class="panel-title" style="text-align: center;font-weight: bold;font-size: 20px; padding: 10px 0 10px 0">
                  <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    <span>PROYECTOS</span>
                  </a>
                </h4>
              </div>
              <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
                <div class="panel-body">
                  Anim pariatur cliche reprehenderit, enim eiusmod high life accusamus terry richardson ad squid. 3 wolf moon officia aute, non cupidatat skateboard dolor brunch. Food truck quinoa nesciunt laborum eiusmod. Brunch 3 wolf moon tempor, sunt aliqua put a bird on it squid single-origin coffee nulla assumenda shoreditch et. Nihil anim keffiyeh helvetica, craft beer labore wes anderson cred nesciunt sapiente ea proident. Ad vegan excepteur butcher vice lomo. Leggings occaecat craft beer farm-to-table, raw denim aesthetic synth nesciunt you probably haven't heard of them accusamus labore sustainable VHS.
                </div>
              </div>
            </div>
          </div>
    </div>
    <div class="col-xs-12 col-md-4">
        <div id="content80m">
            
        </div>
    </div>
    
</div>
    <?php ?>


<script>

$('#collapseOne').on('show.bs.collapse', function () {
    $('#header80m').one('webkitAnimationEnd mozAnimationEnd MSAnimationEnd oanimationend animationend', function(){
//        $('#header80m').hide();
        $('#menuHome').animate({
        'marginTop' : "-=200px" //moves down
        },"fast");
    });
    $('#header80m').removeClass('animated bounceIn').addClass('animated bounceOut');
});
$('#collapseOne').on('hidden.bs.collapse', function () {
//    $('#header80m').show();
    $('#header80m').removeClass('animated bounceOut').addClass('animated bounceIn');
    
});
$(".unTema").click(function(){
    
    $("#content80m").load("proyectos/temas/" + $(this).attr("data-id"));
});




$(":radio").labelauty();
$(document).ready(function(){
$(".demo").labelauty({ 
// Development Mode
// This will activate console debug messages
development: false,

// Trigger Class
// This class will be used to apply styles
class: "labelauty",

// Use icon?
// If false, then only a text label represents the input
icon: true,

// Use text label ?
// If false, then only an icon represents the input
label: true,

// Separator between labels' messages
// If you use this separator for anything, choose a new one
separator: "|",

// Default Checked Message
// This message will be visible when input is checked
checked_label: "Checked",

// Default UnChecked Message
// This message will be visible when input is unchecked
unchecked_label: "Unchecked",

// Force random ID's
// Replace original ID's with random ID's,
force_random_id: false,

// Minimum Label Width
// This value will be used to apply a minimum width to the text labels
minimum_width: false,

// Use the greatest width between two text labels ?
// If this has a true value, then label width will be the greatest between labels
same_width: true
});
});
</script>

@endsection
