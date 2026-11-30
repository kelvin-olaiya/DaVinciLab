angular.module('Materie', []).controller('MaterieController', materieController);

function materieController($scope, $rootScope, $location, $routeParams, wsService)
{
	$scope.materie = [];

	$scope.mMateria = {};
	$scope.nMateria = {};

	$scope.getMaterie = function()
	{
		wsService.get(
			'materie.php',
			{
				action: 'gm'
			},
			function(response)
			{
				$scope.nMateria = {};
				$scope.mMateria = {};
				$scope.materie = response.dati;
			});
	}

	$scope.createMateria = function()
	{
		wsService.post(
			'materie.php',
			{
				action: 'cm',
				materia: $scope.nMateria.materia
			},
			function(response)
			{
				swal('Completato', response.messaggio, 'success');
				$scope.getMaterie();
			},
			function(response)
			{
				swal('Errore', response.errore, 'error');
			});
	}

	$scope.editMateria = function(index)
	{
		$scope.mMateria = angular.copy($scope.materie[index]);
	}
	$scope.updateMateria = function()
	{
		wsService.post(
			'materie.php',
			{
				action: 'um',
				idMateria: $scope.mMateria.IdMateria,
				materia: $scope.mMateria.materia
			},
			function(response)
			{
				swal('Completato', response.messaggio, 'success');
				$scope.getMaterie();
			},
			function(response)
			{
				swal('Errore', response.errore, 'error');
			});
	}

	$scope.deleteMateria = function(Id)
	{
		swal({
			title: 'Sei sicuro?',
			text: "Vuoi veramente eliminare questa materia?",
			type: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Si, procedi!',
			cancelButtonText: 'Annulla'
		}).then(function () 
		{
			wsService.post(
				'materie.php',
				{
					action: 'dm',
					idMateria: Id
				},
				function(response)
				{
					swal('Successo', response.messaggio, 'success');
					$scope.getMaterie();
				},
				function(response)
				{
					swal('Errore', response.errore, 'error');
				}
			);
		});
	}


	$scope.getMaterie();
}