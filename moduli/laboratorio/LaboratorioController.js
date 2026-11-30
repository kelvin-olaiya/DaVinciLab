angular.module('Laboratorio', []).controller('LaboratorioController', laboratorioController);



function laboratorioController($scope, $routeParams,$location, $http, wsService, $rootScope, $interval, settings)
{	
	$scope.settimana = 0;
	$scope.nomeLab = "attendere...";
	$scope.sfondi = ['bg-modern', 'bg-primary', 'bg-info','bg-modern', 'bg-city', 'bg-warning', 'bg-danger'],
	$scope.idDocente = (typeof $rootScope.globals.currentUser.user != 'undefined') ? $rootScope.globals.currentUser.user.id : -1;

	// controllo del main (elenco)
	$scope.laboratori = [];

	//controllo della timetable
	$scope.ore = [1,2,3,4,5];

	$scope.lezioniPrenotate = [];
	$scope.lezioniRegolari = [];
	$scope.lezioniCedute = [];

	$scope.classiFP = [];

	$scope.festivita = [];
	$scope.pfesta = ['', 'F', 'E', 'S', 'T', 'A'];
	$scope.limitiAnno = {inizioAnno: '', fineAnno: ''};

	wsService.get('lezioni.php', {action:'gyl'}, function(response)
	{
		$scope.limitiAnno = response.dati;
	})

	$scope.getLaboratori = function()
	{
		wsService.get('laboratori.php',
		{action: 'gl'},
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
		wsService.get('laboratori.php', {action: 'gln', idLaboratorio: $routeParams.idLab},
			function(response)
			{
				$scope.nomeLab = response.dati;
			});
	}

	$scope.getFestivita = function()
	{
		wsService.get('festivita.php',
		{
			action: 'gf',
		},
		function(response)
		{
			$scope.festivita = response.dati;
		});
	}


	$scope.getLezioni = function()
	{
		wsService.get('lezioni.php',
		{
			action: 'tlpl',
			idLaboratorio: $routeParams.idLab
		},
		function(response)
		{
			$scope.lezioniPrenotate = response.dati.prenotate;
			$scope.lezioniRegolari = response.dati.regolari;
			//console.log(response);
		},
		function(response)
		{
			swal("Errore di connessione", 'Verificare la connesione al server', 'error');
		});
	};
	
	$scope.getLezioniCedute = function()
	{
		wsService.get('lezioni.php',
		{
			action: 'lcl',
			idLaboratorio: $routeParams.idLab
		},
		function(response)
		{
			$scope.lezioniCedute = response.dati;
			console.log($scope.lezioniCedute);
		},
		function(response)
		{
			swal("Errore di connessione", 'Verificare la connesione al server', 'error');
		});
	}

	$scope.getClassi = function()
	{
		wsService.get(
			'classi.php',
			{
				action: 'gcfp'
			},
			function(response)
			{
				$scope.classiFP = response.dati;
			}
		);
	};

	$scope.oggi = function(giorno)
	{
		var data = new Date();
		var oggi = data.toISOString().substring(0,10);

		if(oggi == giorno)
		{
			return true;
		}

		return false;
	}
	
	$scope.settimanaProssima = function()
	{
		$scope.settimana = $location.search().settimana;
		$scope.settimana = parseInt($scope.settimana)+1;
		$scope.giorni = settings.getGiorni($scope.settimana);
		$location.search('settimana',$scope.settimana);
	};
	$scope.settimanaScorsa = function()
	{
		$scope.settimana = $location.search().settimana;
		$scope.settimana = parseInt($scope.settimana)-1;
		$scope.giorni = settings.getGiorni($scope.settimana);
		$location.search('settimana',$scope.settimana);
	};
	$scope.questaSettimana = function()
	{
		$scope.settimana = 0;
		$scope.giorni = settings.getGiorni($scope.settimana);
		console.log($scope.giorni);
		$location.search('settimana',$scope.settimana);
	};

	$scope.canSettimanaProssima = function()
	{
		return true;
	}

	$scope.canSettimanaScorsa = function()
	{
		if($location.search().settimana <= '-1')
		{
			return false;
		}
		
		return true;
	}

	$scope.mostraLezioneRegolare = function(giorno, ora)
	{
		// devo controllare se c'e almeno una lezione nel giorno specificato
		if(typeof $scope.lezioniRegolari[giorno] == 'undefined')
		{
			return false;
		}

		// se si allora controllo che ci sia una lezione nell'ora analizzata
		if(typeof $scope.lezioniRegolari[giorno][ora] == 'undefined')
		{
			return false;
		}

		// fino a qui ce la lezione

		// devo verificare che sia ancora valida
		/*var oggi = settings.getGiorni($location.search().settimana)[giorno-1].perDB;

		var dalGiorno = $scope.lezioniRegolari[giorno][ora].inizio;
		var alGiorno = $scope.lezioniRegolari[giorno][ora].fine;

		if(oggi < dalGiorno || oggi > alGiorno) 
		{
			return false;
		}*/

		return true;
	}
	
	$scope.lezioneCeduta = function(giorno, ora)
	{
		if(typeof $scope.lezioniCedute[giorno] == 'undefined')
		{
			return false;
		}

		if(typeof $scope.lezioniCedute[giorno][ora] == 'undefined')
		{
			return false;
		}

		return true;
	}
	
	$scope.liberaLezioneRegolare = function(idLezione, giorno)
	{
		wsService.post('lezioni.php',
		{
			action: 'llr', //liberaLezioneRegolare
			idLezioneRegolare: idLezione,
			giorno: giorno
		},
		function(response)
		{
			//$scope.getLezioni();
			$scope.getLezioniCedute();
		},
		function(response)
		{
			swal("Errore",response.errore, 'error');
		});
	}
	
	$scope.riprendiLezioneRegolare = function(id)
	{
		wsService.post('lezioni.php',
		{
			action: 'rlr', //liberaLezioneRegolare
			id: id
		},
		function(response)
		{
			//$scope.getLezioni();
			$scope.getLezioniCedute();
		},
		function(response)
		{
			swal("Errore",response.errore, 'error');
		});
	}

	$scope.mostraLezionePrenotata = function(giorno, ora)
	{
		if(typeof $scope.lezioniPrenotate[giorno] == 'undefined')
		{
			return false;
		}

		if(typeof $scope.lezioniPrenotate[giorno][ora] == 'undefined')
		{
			return false;
		}

		return true;
	}
	//-----------------------------------------------------------------
		
	$scope.utenteLoggato = function()
	{
		if(typeof $rootScope.globals.currentUser.user != 'undefined')
		{
			$scope.idDocente = $rootScope.globals.currentUser.user.id;
			return true;
		}
		return false;
	}

	$scope.prenotabile = function(giorno, ora)
	{
		var data = new Date();
		var oggi = data.toISOString().substring(0,10);

		if(oggi > giorno)
		{
			return false;
		}

		if(oggi == giorno && $scope.ora < ora)
		{
			return false;
		}

		return true;
	}

	$scope.festa = function(giorno)
	{	
		for(var i = 0; i < $scope.festivita.length; i++)
		{
			if(giorno >= $scope.festivita[i].inizio && giorno <= $scope.festivita[i].fine)
			{
				return true;
			}
		}
		return false;
	}

	

	$scope.getTime = function()
	{
		wsService.get(
			'ora.php',{},
			function(response)
			{
				$scope.ora = response.dati;
			}
		);		
	};
	

	$scope.prenotaLezione = function(giorno, ora)
	{
		var classi = $scope.classiFP;
		var options = {};

		$.map(classi, function(o)
		{
			options[o.IdClasse] = o.classe;
		});

		swal(
		{
			title: 'Prenotazione',
			text: 'Seleziona la classe con cui vuoi prenotare il laboratorio',
			input: 'select',
			inputOptions: options,
			showCancelButton: true,
			animation: 'slide-from-top',
			inputPlaceholder: 'Selezione la classe'
		})
		.then(
			function(inputValue){
			if(inputValue)
			{
				wsService.post('lezioni.php',
				{
					action: 'clp', //nuovalezione
					idDocente: $rootScope.globals.currentUser.user.id,
					idClasse: parseInt(inputValue),
					giorno: giorno,
					ora: ora,
					idLaboratorio: $routeParams.idLab
				},
				function(response)
				{
					$scope.getLezioni();
				},
				function(response)
				{
					swal("Errore",response.errore, 'error');
				});
			}
		},function(){});
	};

	$scope.modificaLezione = function(idLezione)
	{
		var classi = $scope.classiFP;
		var options = {};
		$.map(classi, function(o)
		{
			options[o.IdClasse] = o.classe;
		});
		swal({
			title: 'Prenotazione',
			text: 'Seleziona la classe con cui vuoi prenotare il laboratorio',
			input: 'select',
			inputOptions: options,
			showCancelButton: true,
			animation: 'slide-from-top',
			inputPlaceholder: 'Selezione la classe'
		}).then(function(inputValue){
		if(inputValue)
		{
			// valuta se prendere l'ID del docente da qui o dal server
			//$scope.showLoader = true;
			wsService.post('lezioni.php',
			{
				action: 'ulp', //modificaPrenotazione
				idLezione: idLezione,
				idClasse: inputValue
			},
			function(response)
			{
				$scope.getLezioni();
			},
			function(response)
			{
				swal("Errore",response.errore, 'error');
			});
		}});
	};

	$scope.cancellaLezione = function(IdLezione)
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
	if(typeof $routeParams.idLab == 'undefined')
	{
		$scope.getLaboratori();
		$scope.getTime();
		
		//var stop2 = $interval($scope.getTime, 10000);
	}
	if($routeParams.idLab > 0)
	{
		//$scope.getTime();
		//var stop3 = $interval($scope.getTime, 10000);
		$scope.getLabName();
		$scope.getClassi();
		$scope.getFestivita();
		$scope.getLezioni();
		$scope.getLezioniCedute();

		if(typeof $location.search().settimana == 'undefined')
		{
			$location.search('settimana', 0);
		}
		$scope.giorni = settings.getGiorni($location.search().settimana);
		//var stop = $interval($scope.loadLezioni, 10*1000);
	}
}