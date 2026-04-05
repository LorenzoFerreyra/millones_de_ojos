angular.module('CategoriasFactory', [])
    .factory('CategoriasFactory', function($http){
  var urlApi = 'http://127.0.0.1:8000/';
  return {
    list: function (callback){
      $http({
        method: 'GET',
        url: urlApi + 'api/categorias',
        cache: false
      }).then(callback);
    },
  };
});
