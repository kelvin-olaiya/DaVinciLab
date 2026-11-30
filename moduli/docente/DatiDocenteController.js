angular.module('DatiDocente', []).controller('DatiDocenteController', datiDocenteController);

function datiDocenteController($scope, $rootScope, $location, wsService, $routeParams)
{
	if(typeof $rootScope.globals.currentUser.user == 'undefined')
	{
		$location.path('/login');
	}

	$scope.dati = {};

	$scope.getDati = function()
	{
		wsService.get('docenti.php',
		{
			action: 'gid',
			idDocente: $rootScope.globals.currentUser.user.id
		},
		function(response)
		{
			$scope.dati = response.dati[0];
			console.log($scope.dati);
		},
		function(response)
		{

		});
	}

	$scope.updateDati = function()
	{
		wsService.post('docenti.php',
		{
			action: 'ud',
			idDocente: $rootScope.globals.currentUser.user.id,
			nome: $scope.dati.nome,
			cognome: $scope.dati.cognome,
			idMateria: $scope.dati.idMateria,
			email: $scope.dati.email,
			username: $scope.dati.username
		},
		function(response)
		{
			swal('Operazione completata', response.messaggio, 'success');
			$scope.getDati();
		},
		function(response)
		{
			swal('Errore', response.errore, 'error');
		});
	}

	$scope.getDati();
}