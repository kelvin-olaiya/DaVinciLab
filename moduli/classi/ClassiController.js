angular.module('Classi', []).controller('ClassiController', classiController);



function classiController($scope, wsService)
{
	$scope.ricerca = {};

	$scope.indirizziDiStudio = [];
	$scope.anniDiStudio = [1,2,3,4,5];
	$scope.classi = [];
	$scope.lezioniP = [];
	$scope.lezioniR = [];

	$scope.classLoading = false;

	

	$scope.giorni = ['Domenica', 'Lunedi', 'Martedi', 'Mercoledi', 'Giovedi', 'Venerdi', 'Sabato'];

	

	$scope.getIndirizziDiStudio = function()
	{
		wsService.get(
			'classi.php',
			{
				action: 'gis'
			},
			function(response)
			{
				$scope.indirizziDiStudio = response.dati;
			}
		);
	};

	$scope.getClassi = function()
	{
		$scope.classLoading = true;
		wsService.get(
			'classi.php',
			{
				action: 'gcioa',
				indirizzo: $scope.ricerca.indirizzo,
				anno: $scope.ricerca.anno
			},
			function(response)
			{
				$scope.classi = response.dati;
				$scope.classLoading = false;
			}
		);
	};

	$scope.resetClassi = function()
	{
		$scope.classi = [];
	}

	$scope.getLezioni = function(idClasse)
	{
		wsService.get(
			'lezioni.php',
			{
				action: 'glc',
				idClasse: idClasse
			},
			function(response)
			{
				$scope.lezioniP = response.dati.prenotate;
				$scope.lezioniR = response.dati.regolari;
			}
		);
	}

	$scope.getIndirizziDiStudio();
}