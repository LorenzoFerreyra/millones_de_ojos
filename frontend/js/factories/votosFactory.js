angular.module('VotosFactory', [])
    .factory('VotosFactory', function($http){
  var urlApi = 'http://127.0.0.1:8000/';
  return {
    save: function(data, callback){
        console.log(data);
      $http({
        method: "POST",
         url: urlApi + 'api/voto',
        data: data
      }).then(callback);
    }
  };
});
