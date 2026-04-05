angular.module('PoliticosFactory', [])
       .factory('PoliticosFactory', function($http){
  return {
    find: function(data, callback){
      $http({
        method: 'GET',
        url: 'http://apidev.millonesdeojos.com/api/politicos',
        params: data,
        cache: false
      }).then(callback);
    }
  };
});
