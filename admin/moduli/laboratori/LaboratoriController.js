angular.module('Laboratori', []).controller('LaboratoriController', laboratoriController);

function laboratoriController($scope, $location, $rootScope, wsService)
{
	$scope.laboratori = [];

	$scope.nLaboratorio = {};
	$scope.mLaboratorio = {};

	$scope.getLaboratori = function()
	{
		wsService.get(
			'laboratori.php',
			{
				action: 'gl'
			},
			function(response)
			{
				$scope.nLaboratorio = {};
				$scope.mLaboratorio = {};
				$scope.laboratori = response.dati;
			});
	}

	$scope.createLaboratorio = function()
	{
		wsService.post(
			'laboratori.php',
			{
				action: 'cl',
				laboratorio: $scope.nLaboratorio.laboratorio
			},
			function(response)
			{
				swal('Completato', response.messaggio, 'success');
				$scope.getLaboratori();
			},
			function(response)
			{
				swal('Errore', response.errore, 'error');
			});
	}


	$scope.editLaboratorio = function($index)
	{
		$scope.mLaboratorio = angular.copy($scope.laboratori[$index]);
	}

	$scope.updateLaboratorio = function()
	{
		wsService.post(
			'laboratori.php',
			{
				action: 'ul',
				idLaboratorio: $scope.mLaboratorio.IdLaboratorio,
				laboratorio: $scope.mLaboratorio.laboratorio
			},
			function(response)
			{
				swal('Completato', response.messaggio, 'success');
				$scope.getLaboratori();
			},
			function(response)
			{
				swal('Errore', response.errore, 'error');
			});
	}

	$scope.deleteLaboratorio = function(Id)
	{
		swal({
			title: 'Sei sicuro?',
			text: "Vuoi veramente eliminare questo Laboratorio?",
			type: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Si, procedi!',
			cancelButtonText: 'Annulla'
		}).then(function () 
		{
			wsService.post(
				'laboratori.php',
				{
					action: 'dl',
					idLaboratorio: Id
				},
				function(response)
				{
					swal('Successo', response.messaggio, 'success');
					$scope.getLaboratori();
				},
				function(response)
				{
					swal('Errore', response.errore, 'error');
				}
			);
		});
	}


	$scope.getLaboratori();



}