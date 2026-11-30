angular.module('Docente', []).controller('DocenteController', docenteController);

function docenteController($scope, $rootScope, $location, wsService, $routeParams)
{
	// if(typeof $rootScope.globals.currentUser.user == 'undefined')
	// {
	// 	$location.path('/login');
	// }
	
	$scope.user = $rootScope.globals.currentUser.user;
	$scope.lezioniP = [];
	$scope.lezioniR = [];
	
	
	
	$scope.giorni = ['Domenica', 'Lunedi', 'Martedi', 'Mercoledi', 'Giovedi', 'Venerdi', 'Sabato'];
	
	$scope.getLezioni = function()
	{
		wsService.get(
			'lezioni.php',
			{
				action: 'gld',
				idDocente: $rootScope.globals.currentUser.user.id
			},
			function(response)
			{
				$scope.lezioniP = response.dati.prenotate;
				$scope.lezioniR = response.dati.regolari;
			}
		);
	};
	
	$scope.deleteLezione = function(IdLezione)
	{
		swal({
			title: 'Sei sicuro?',
			text: "Vuoi veramente cancellare questa prenotazione",
			type: 'warning',
			showCancelButton: true,
			confirmButtonColor: '#3085d6',
			cancelButtonColor: '#d33',
			confirmButtonText: 'Si, eliminala!',
			cancelButtonText: 'Annulla'
		}).then(function () {
			//swal('Deleted!','Your file has been deleted.','success');
			//$scope.showLoader = true;
			wsService.post('lezioni.php',
				{
					action: 'dlp',
					idLezione: IdLezione
				},
				function(response)
				{
					swal("Successo", response.messaggio, 'success');
					$scope.getLezioni();
				},
				function(response)
				{
					swal("Errore", response.errore, 'error');
				})
			});
		};
	
	$scope.inviaSegnalazione = function()
	{
		wsService.post(
			'segnalazioni.php',
			{
				action: 'as',
				segnalazione: $scope.segnalazione
			},
			function(response)
			{
				swal('Ricevuto', response.messaggio, 'success');
			},
			function(response)
			{
				swal('Errore', response.errore, 'error');
			}
		);
	};
	
	$scope.getLezioni();
}