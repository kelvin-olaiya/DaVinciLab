angular.module('Dashboard', []).controller('DashboardController', dashboardController);

function dashboardController($scope, $rootScope, $location, wsService)
{
	$scope.admin = $rootScope.globals.currentUser.user;
	
	$scope.ora = 0;
	$scope.lezioniAdesso = [];
	$scope.lezioniDopo = [];
	
	$scope.numDoc = 0;
	$scope.numClassi = 0;
	$scope.numLezP = 0;
	$scope.numLezR = 0;
	
	
	$scope.getOra = function()
	{
		wsService.get('ora.php',{},
			function(response)
			{
				$scope.ora = response.dati;
				$scope.loadThisHour();
				$scope.loadNextHour();
			});
	};
	
	$scope.loadDashboardValues = function()
	{
		wsService.get(
			'dashboard.php',
			{
				action: 'gv'
			},
			function(response)
			{
				$scope.numDoc = response.numDoc;
				$scope.numClassi = response.numClass;
				$scope.numLezP = response.numLezP;
				$scope.numLezR = response.numLezR;
			}
		);
	};
	
	$scope.loadThisHour = function()
	{
		wsService.get(
			'lezioni.php',
			{
				action: 'gthl',
				ora: $scope.ora
			},
			function(response)
			{
				$scope.lezioniAdesso = response.dati;
			}
		);
	};
	
	$scope.loadNextHour = function()
	{
		wsService.get(
			'lezioni.php',
			{
				action: 'gnhl',
				ora: $scope.ora
			},
			function(response)
			{
				$scope.lezioniDopo = response.dati;
			}
		);
	};
	
	$scope.getOra();
	$scope.loadDashboardValues();	
}