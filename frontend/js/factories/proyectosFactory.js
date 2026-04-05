angular.module('ProyectosFactory', [])
    .factory('ProyectosFactory', function($http){
  var urlApi = 'http://127.0.0.1:8000/';
  return {
    list: function (callback){
      $http({
        method: 'GET',
        url: urlApi + 'api/proyectos',
        cache: false
      }).then(callback);
    },
    filter: function(data, callback){
      $http({
        method: 'GET',
        url: urlApi + 'api/proyectos',
        params: data,
        cache: false
      }).then(callback);
    }
  };
});
