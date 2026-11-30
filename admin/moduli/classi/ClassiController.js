angular.module('Classi', []).controller('ClassiController', classiController);

function classiController($scope, $location, $rootScope, wsService)
{
	$scope.classi = [];
	
	$scope.indirizzi = [];

	$scope.getClassi = function()
	{
		wsService.get(
			'classi.php',
			{
				action: 'gc'
			},
			function(response)
			{
				$scope.nClasse = {};
				$scope.mClasse = {};
				$scope.classi = response.dati;
			}
		);
	}

	$scope.getIndirizziStudio = function()
	{
		wsService.get(
			'classi.php',
			{
				action: 'gis'
			},
			function(response)
			{
				$scope.indirizzi = response.dati;
			}
		);
	}

	$scope.createClasse = function()
	{
		wsService.post(
			'classi.php',
			{
				action: 'cc',
				classe: $scope.nClasse.classe,
				indirizzo: $scope.nClasse.idIndirizzo,
				anno: $scope.nClasse.anno
			},
			function(response)
			{
				swal('Completato', response.messaggio, 'success');
				$scope.getClassi();
			},
			function(response)
			{
				swal('Errore', response.errore, 'error');
			}
		);
	}

	$scope.editClasse = function(index)
	{
		$scope.mClasse = angular.copy($scope.classi[index]);
	}
	
	$scope.updateClasse = function()
	{
		wsService.post(
			'classi.php',
			{
				action: 'uc',
				idClasse: $scope.mClasse.IdClasse,
				classe: $scope.mClasse.classe,
				indirizzo: $scope.mClasse.IdIndirizzo,
				anno: $scope.mClasse.anno
			},
			function(response)
			{
				swal('Completato', response.messaggio, 'success');
				$scope.getClassi();
			},
			function(response)
			{
				swal('Errore', response.errore, 'error');
			}
		);
	}

	
	
	
	
	
	$scope.searchClass = function()
	{
		wsService.post(
			'classi.php',
			{
				action: 'sc',
				anno: $scope.sClasse.anno,
				indirizzo: $scope.sClasse.idIndirizzo
			},
			function(response)
			{
				$scope.classi = response.dati;
			},
			function(response)
			{
				swal('Errore', response.errore, 'error');
			}
		);
	};
	
	
	
	$scope.resetSearch = function()
	{
		$scope.sClasse = {};
		$scope.getClassi();
	}
	
	
	
	$scope.deleteClasse = function(Id)
	{
		swal({
			title: 'Sei sicuro?',
			text: "Vuoi veramente eliminare questa Classe? Tutte le lezioni effettuate da questa classe verrano cancellate!",
			type: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Si, procedi!',
			cancelButtonText: 'Annulla'
		}).then(function () 
		{
			wsService.post(
				'classi.php',
				{
					action: 'dc',
					idClasse: Id
				},
				function(response)
				{
					swal('Successo', response.messaggio, 'success');
					$scope.getClassi();
				},
				function(response)
				{
					swal('Errore', response.errore, 'error');
				}
			);
		});
	}
	
	$scope.getClassi();
	$scope.getIndirizziStudio();
}