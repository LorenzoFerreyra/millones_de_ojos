var materialAdmin = angular.module('materialAdmin', [
    'ngAnimate',
    'ngResource',
    'ui.router',
    'ui.bootstrap',
    'angular-loading-bar',
    'oc.lazyLoad',
    'nouislider',
    'ngTable',
    'ngLodash',
    'CategoriasFactory',
    'ProyectosFactory',
    'VotosFactory',
    'UsuarioPoliticoFactory'
]);
materialAdmin.constant('urlApi', "http://127.0.0.1:8000/");
materialAdmin.value('myVars', {
    urlApi:"http://127.0.0.1:8000/"
});
 