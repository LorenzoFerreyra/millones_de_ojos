angular.module('UsuarioPoliticoFactory', [])
    .factory('UsuarioPoliticoFactory', function($http){
  var urlApi = 'http://127.0.0.1:8000/';
  return {
    list: function(data, callback){
      $http({
        method: 'GET',
        url: urlApi + 'api/usuarios/' + data.id_usuario + '/politicos',
        cache: false
      }).then(callback);
    }
  };
});
