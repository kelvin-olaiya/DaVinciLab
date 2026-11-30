var myApp = angular.module('daVinciLab', ['ngRoute',
	 'ngAnimate',
	 'ngCookies',
	 'Login',
	 'Dashboard',
	 'navBar',
	 'Docenti',
	 'Materie',
	 'Classi',
	 'Lezioni',
	 'Laboratori']);
myApp.config(function($routeProvider)
{

	$routeProvider
		.when('/',
		{
			controller: 'LoginController',
			templateUrl: 'moduli/autenticazione/views/login.html'
		})
		.when('/dashboard',
		{
			controller: 'DashboardController',
			templateUrl: 'moduli/dashboard/views/dashboard.html'
		})
		.when('/doc',
		{
			controller: 'DocentiController',
			templateUrl: 'moduli/docenti/views/docenti.html'
		})
		.when('/materie',
		{
			controller: 'MaterieController',
			templateUrl: 'moduli/materie/views/materie.html'
		})
		.when('/classi',
		{
			controller: 'ClassiController',
			templateUrl: 'moduli/classi/views/classi.html'
		})
		.when('/lezioni/regolari',
		{
			controller: 'LezioniController',
			templateUrl: 'moduli/lezioni/views/regolari.html',
			reloadOnSearch: false
		})
		.when('/lab',
		{
			controller: 'LaboratoriController',
			templateUrl: 'moduli/laboratori/views/laboratori.html'
		})
		.otherwise({ redirectTo: '/' });


});

myApp.value('baseUrl', config.baseUrl);

myApp.run(function($rootScope, $cookies, $location)
{
	$rootScope.globals = {};
	$rootScope.globals.currentUser = {};

	$rootScope.globals.currentUser.user = $cookies.getObject('currentAdmin');
	if((typeof $rootScope.globals.currentUser.user != 'undefined') && $location.path() == '/')
	{
		$location.path('/dashboard');
	}

	$rootScope.$on('$routeChangeStart', function(event, next,current)
	{
		if(next.$$route.originalPath == '/')
		{
			if(typeof $rootScope.globals.currentUser.user != 'undefined')
			{
				$location.path('/dashboard');
			}
		}
		else if(next.$$route.originalPath != '/')
		{
			if(typeof $rootScope.globals.currentUser.user == 'undefined')
			{
				// fermo il cambio route
				event.preventDefault();

				// lo reindirizzo verso la login page
				$location.path('/');
			}
		}		
	})
});

angular.module('navBar', ['ngCookies']).controller('NavBarController', function($scope, $rootScope, $location, $cookies){
	$scope.$watch(function(){
		return $rootScope.globals.currentUser.user;
	}, function(newValue, oldValue)
	{
		if(typeof newValue != 'undefined')
		{
			$scope.showNavBar = true;
		}
		else
		{
			$scope.showNavBar = false;
		}
	});

	$scope.logout = function()
	{
		$cookies.remove('currentAdmin');
		$rootScope.globals.currentUser = {};
		swal("Logout avvenuto!", '', 'success');
		$location.path('#/');
	};
})
