angular.module('Login', ['ngCookies']).controller('LoginController', loginController);

function loginController($scope,$rootScope ,wsService, $location, $cookies)
{
	$scope.login = {
		username: '',
		password: ''
	};
	
	$scope.process = false;
	
	$scope.badLog = false;
	$scope.login = function()
	{
		$scope.badLog = false;
		$scope.process = true;
		var username = $scope.login.username;
		var password = $scope.login.password;
		
		wsService.post(
			'login.php',
			{
				action: 'al',
				username: username,
				password: password
			},
			function(response)
			{
				var user = response.dati[0];
				
				var dati = {
					nome: user.nome,
					cognome: user.cognome,
					id: user.IdAdmin
				};
				
				$cookies.remove('currentAdmin');
				$rootScope.globals.currentUser.user = dati;
				$cookies.putObject('currentAdmin', $rootScope.globals.currentUser.user);
				
				$location.path('/dashboard');
			},
			function(response)
			{
				$scope.badLog = true;
				$scope.process = false;
			}
		);
	}
}