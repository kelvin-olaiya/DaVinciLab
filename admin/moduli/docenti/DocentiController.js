angular.module('Docenti', []).controller('DocentiController', docentiController);

function docentiController($scope, $rootScope, $location, wsService, baseUrl)
{
	$scope.docenti = [];
	$scope.materie = [];
	$scope.search = {};

	$scope.nDocente = {};
	$scope.mDocente = {};

	$scope.getDocenti = function()
	{
		wsService.get(
			'docenti.php',
			{
				action: 'gd'
			},
			function(response)
			{
				$scope.nDocente = {};
				$scope.mDocente = {};
				$scope.resetSearch();

				$scope.docenti = response.dati;
			}
		);
	}
	
	$scope.searchDocenti = function()
	{
		wsService.post(
			'docenti.php',
			{
				action: 'sd',
				nome: $scope.search.nome,
				cognome: $scope.search.cognome,
				idMateria: $scope.search.idMateria,
				username: $scope.search.username
			},
			function(response)
			{
				$scope.docenti = response.dati;
			}
		);	
	};
	
	$scope.resetSearch = function()
	{
		$scope.search = {};
	}
	
	$scope.getMaterie = function()
	{
		wsService.get(
			'materie.php',
			{
				action: 'gm'
			},
			function(response)
			{
				$scope.materie = response.dati;
			}
		);
	};

	$scope.createDocente = function()
	{
		wsService.post(
			'docenti.php',
			{
				action: 'cd',
				nome: $scope.nDocente.nome,
				cognome: $scope.nDocente.cognome,
				idMateria: $scope.nDocente.idMateria
			},
			function(response)
			{
				swal('Completato', response.messaggio, 'success');
				$scope.getDocenti();
			},
			function(response)
			{
				swal('Errore', response.errore, 'error');
			});
	}

	$scope.editDocente = function(indice)
	{
		$scope.mDocente = $scope.docenti[indice];
	}

	$scope.updateDocente = function()
	{
		wsService.post(
			'docenti.php',
			{
				action: 'ud',
				idDocente: $scope.mDocente.IdDocente,
				nome: $scope.mDocente.nome,
				cognome: $scope.mDocente.cognome,
				idMateria: $scope.mDocente.idMateria,
				username: $scope.mDocente.username,
				email: $scope.mDocente.email
			},
			function(response)
			{
				swal('Completato', response.messaggio, 'success');
				$scope.getDocenti();
			},
			function(response)
			{
				swal('Errore', response.errore, 'error');
			});
	}
	
	
	
	$scope.deleteDoc = function(Id)
	{
		swal({
			title: 'Sei sicuro?',
			text: "Vuoi veramente eliminare questo docente? Tutte le lezioni effettuate da questo docente verrano cancellate!",
			type: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Si, procedi!',
			cancelButtonText: 'Annulla'
		}).then(function () 
		{
			wsService.post(
				'docenti.php',
				{
					action: 'dd',
					idDocente: Id
				},
				function(response)
				{
					swal('Successo', response.messaggio, 'success');
					$scope.getDocenti();
				},
				function(response)
				{
					swal('Errore', response.errore, 'error');
				}
			);
		});
	};
	
	$scope.getDocenti();
	$scope.getMaterie();
}