angular.module('Lezioni', []).controller('LezioniController', lezioniController);

function lezioniController($scope, $rootScope, $location, wsService)
{
	$scope.docenti = [];
	$scope.classi = [];
	$scope.laboratori = [];
	$scope.currentLabId = 0;
	
	$scope.lezioniRegolari = [];
	
	$scope.lezione = {};
	$scope.giorni = [];
	$scope.ore = [1, 2, 3, 4, 5];
	
	
	$scope.setGiorni = function()
	{
		var lun = {giorno:'Lunedi', num:1}; 
		var mar = {giorno:'Martedi', num:2};
		var mer = {giorno:'Mercoledi', num:3};
		var gio = {giorno:'Giovedi', num:4};
		var ven = {giorno:'Venerdi', num:5};
		var sab = {giorno:'Sabato', num:6};

		var giorni = [lun, mar, mer, gio, ven, sab];
		$scope.giorni = giorni;
	}

	$scope.setGiorni();

	$scope.changeLab = function(IdLab)
	{
		$location.search('IdLab', IdLab);
		$scope.getLabName();
		$scope.getLezioniRegolari();
		$scope.currentLabId = $location.search().IdLab;
	};
	
	$scope.loadDocenti = function()
	{
		wsService.get(
			'docenti.php',
			{
				action: 'gd'
			},
			function(response)
			{
				$scope.docenti = response.dati;
			}
		);
	};
	
	$scope.loadClassi = function()
	{
		wsService.get(
			'classi.php',
			{
				action: 'gc'
			},
			function(response)
			{
				$scope.classi = response.dati;
			}
		);
	};
	
	$scope.loadLaboratori = function()
	{
		wsService.get(
			'laboratori.php',
			{
				action: 'gl'
			},
			function(response)
			{
				$scope.laboratori = response.dati;
			},
			function(response)
			{
				swal("Opss...", 'nessun lab trovato', 'warning');
			});
	};
	
	$scope.getLabName = function()
	{
		wsService.get(
			'laboratori.php',
			{
				action: 'gln',
				idLaboratorio: $location.search().IdLab
			},
			function(response)
			{
				$scope.currentLab = response.dati;
			},
			function(response)
			{
				$scope.currentLab = "###";
				swal('Errore', response.errore, 'error');
		});
	}
	
	$scope.getLezioniRegolari = function()
	{
		wsService.get(
			'lezioni.php',
			{
				action: 'glr',
				idLaboratorio: $location.search().IdLab
			},
			function(response)
			{
				$scope.lezioniRegolari = response.dati;
			}
		);
	};
	
	$scope.newLezione = function(day,hour)
	{
		$scope.lezione.edit = false;
		$scope.lezione = {};
		$scope.lezione.idLaboratorio = $scope.currentLabId;
		$scope.lezione.giorno = day;
		$scope.lezione.ora = hour;
		
		$("#lezioneRegolare").modal('show');
	};
	
	$scope.closeModal = function()
	{
		$scope.lezione = {};
		$("#lezioneRegolare").modal('hide');
	}
	
	$scope.editLezione = function(lez)
	{
		$scope.lezione.edit = true;
		$scope.lezione.giorno = lez.giorno;
		$scope.lezione.ora = lez.ora;
		$scope.lezione.idDocente = lez.idDocente;
		$scope.lezione.idClasse = lez.idClasse;
		$scope.lezione.idLaboratorio = lez.currentLabId;
		$scope.lezione.idLezione = lez.IdLezioneRegolare;
		
		$("#lezioneRegolare").modal('show');
		
		/*$scope.lezione.inizio = $scope.lezioniRegolari[index].inizio;
		$scope.lezione.fine = $scope.lezioniRegolari[index].fine;*/
	};
	
	$scope.submitNewLezione = function()
	{
		wsService.post(
			'lezioni.php',
			{
				action: 'clr',
				idLaboratorio: $scope.lezione.idLaboratorio,
				idDocente: $scope.lezione.idDocente,
				idClasse: $scope.lezione.idClasse,
				giorno: $scope.lezione.giorno,
				ora: $scope.lezione.ora 
			},
			function(response)
			{
				swal('Successo', response.messaggio, 'success');
				$scope.getLezioniRegolari();
				$scope.closeModal();
			},
			function(response)
			{
				swal('Errore', response.errore, 'error');
			}
		);
	};
	
	$scope.submitEditLezione = function()
	{
		wsService.post(
			'lezioni.php',
			{
				action: 'ulr',
				idLaboratorio: $scope.lezione.idLaboratorio,
				idLezione: $scope.lezione.idLezione,
				idDocente: $scope.lezione.idDocente,
				idClasse: $scope.lezione.idClasse,
				giorno: $scope.lezione.giorno,
				ora: $scope.lezione.ora 
			},
			function(response)
			{
				swal('Successo', response.messaggio, 'success');
				$scope.getLezioniRegolari();
				$scope.closeModal();
			},
			function(response)
			{
				swal('Errore', response.errore, 'error');
			}
		);
	};
	
	$scope.deleteLezione = function(idLezione)
	{
		wsService.post(
			'lezioni.php',
			{
				action: 'dlr',
				idLezione: idLezione
			},
			function(response)
			{
				$scope.getLezioniRegolari();
			},
			function(response)
			{
				swal('Errore', response.errore, 'error');
			}
		);
	};
	
	
	if(typeof $location.search().IdLab == 'undefined')
	{
		$location.search('IdLab', 1);
		$scope.currentLabId = 1;
		$scope.getLezioniRegolari();
		$scope.getLabName();
	}
	else
	{
		$scope.getLabName();
		$scope.getLezioniRegolari();
		$scope.currentLabId = $location.search().IdLab;
	}
	
	$scope.loadDocenti();
	$scope.loadClassi();
	$scope.loadLaboratori();
}