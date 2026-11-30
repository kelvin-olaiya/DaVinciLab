angular.module('Login', ['ngCookies']).controller('LoginController', loginController);

function loginController($scope, $http, $httpParamSerializerJQLike, $interval, $rootScope, wsService, $cookies)
{

	$scope.user = {};
	$scope.badCred = false;
	$scope.good = false;
	$scope.process = false;
	
	
	
	$scope.login = function()
	{
		$scope.process = true;
		var dati = {
				action: 'dl',
				username: $scope.user.username,
				password: $scope.user.password			
			};
			
		wsService.post(
			'login.php',dati,
			function(response)
			{	
				var user = response.dati[0];
				
				var dati = {
					nome: user.nome,
					cognome: user.cognome,
					id: user.IdDocente
				};
				
				$cookies.remove('currentUser');
				$rootScope.globals.currentUser.user = dati;
				
				$cookies.putObject('currentUser', $rootScope.globals.currentUser.user);
				
				$scope.badCred = false;
				$scope.good = true;
				
				window.history.back();
			},
			function(response)
			{
				$scope.badCred = true;
				$scope.good = false;
				$scope.process = false;
			}
			
		);
	};
}