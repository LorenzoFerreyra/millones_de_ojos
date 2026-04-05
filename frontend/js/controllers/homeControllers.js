materialAdmin.controller('HomeControllers', function ($scope, $rootScope, CategoriasFactory,growlService,$timeout,$location){

    growlService.growl('Bienvenido a 80m!', 'inverse')
        
    // Detact Mobile Browser
    if( /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) ) 
    {
       angular.element('html').addClass('ismobile');
       this.sidebarToggle.left = false;
    }

    CategoriasFactory.list(function(categorias) {
        $scope.categorias = categorias.data;
    });
    
    $scope.setAnimation = function( target ) 
    {
        animationDuration = 1200;
           
        angular.element('#categoria-'+target.id).addClass('flipOutY');
        
        $timeout(function(){
            $location.path('/categories/'+target.id);
        }, animationDuration);
    };
    
    
    
});


materialAdmin.controller('ChooseInitiativeControllers', function ($scope, $stateParams, ProyectosFactory,VotosFactory,lodash,$timeout,$location){

    var currentUserId = parseInt(localStorage.getItem('mdo_user_id') || '1', 10);

    var iniciativasTodas;
    var indexIniciativa;
    
    $scope.type = 'info';
    $scope.dynamic = 0;
    $scope.mostrarBotonResultado = false;
    
    ProyectosFactory.filter( $stateParams, function(iniciativas) {
        iniciativasTodas = iniciativas.data;
        $scope.iniciativasMostrando = iniciativasTodas.slice(0, 3);
        indexIniciativa = lodash.size($scope.iniciativasMostrando);
        $scope.max = lodash.size(iniciativasTodas);
    });
    
    $scope.meRepresenta = function ( unaIniciativa )
    {
        angular.element('#proyecto-'+unaIniciativa.idProyecto).addClass('bounceOut');

        animationDuration = 1200;
           
        VotosFactory.save( {
            usuario_id : currentUserId,
            proyecto_id : unaIniciativa.idProyecto,
            voto : 1
            
        } );
        
        $timeout(function(){
            //var index = lodash.findIndex($scope.iniciativasMostrando, {idProyecto :unaIniciativa.idProyecto} );
            lodash.remove($scope.iniciativasMostrando, {idProyecto :unaIniciativa.idProyecto} );
            
            if(lodash.size(iniciativasTodas) > indexIniciativa)
            {
                $scope.iniciativasMostrando.push(  iniciativasTodas[indexIniciativa++] ) ;
            } 
                $scope.dynamic ++;
            if($scope.dynamic === $scope.max)
            {
                $scope.mostrarBotonResultado = true;
            }
            
        }, animationDuration);
        
    }
    $scope.noMeRepresenta = function ( unaIniciativa )
    {
        
    }
    $scope.noOpino = function ( unaIniciativa )
    {
        
    }
    
    
    $scope.setAnimation = function( target ) 
    {
        animationDuration = 1200;
           
        angular.element('#categoria-'+target.id).addClass('flipOutY');
        
        $timeout(function(){
            $location.path('/categories/'+target.id);
        }, animationDuration);
    };
});


materialAdmin.controller('AfinidadPoliticaControllers', function ($scope,urlApi,UsuarioPoliticoFactory, $stateParams, lodash,$timeout,$location){
    var currentUserId = parseInt(localStorage.getItem('mdo_user_id') || '1', 10);
    $scope.urlApi = urlApi;
    $scope.type = 'info';
    $scope.dynamic = 10;
    $scope.max = 100;
    UsuarioPoliticoFactory.list({id_usuario: currentUserId},function( afinidades ){
        $scope.afinidades = afinidades.data;
    });
});