myApp.factory('settings', settings);

function settings()
{
	var set = {};

	set.getGiorni = function(settimana = 0)
	{
		var data = new Date();
		var giorno = data.getDate();
		var mese = data.getMonth();
		var anno = data.getFullYear();
		var giornoNum = data.getDay();
		
		// non so perche devo aggiungere 1
		var lunedi = new Date(anno, mese, giorno - (giornoNum-1) + (7 * settimana) + 1);
		var martedi = new Date(anno, mese, giorno - (giornoNum-2) + (7 * settimana) + 1);
		var mercoledi = new Date(anno, mese, giorno - (giornoNum-3) + (7 * settimana) + 1);
		var giovedi = new Date(anno, mese, giorno - (giornoNum-4) + (7 * settimana) + 1);
		var venerdi = new Date(anno, mese, giorno - (giornoNum-5) + (7 * settimana) + 1);
		var sabato = new Date(anno, mese, giorno - (giornoNum-6) + (7 * settimana) + 1);
		
		var lun = {
			giorno: lunedi.toISOString().substring(0, 10).split('-').reverse().join('/'),
			testo: "LUNEDI",
			perDB: lunedi.toISOString().substring(0, 10),
			perReg: 1
		};
		var mar = {
			giorno: martedi.toISOString().substring(0, 10).split('-').reverse().join('/'),
			testo: "MARTEDI",
			perDB: martedi.toISOString().substring(0, 10),
			perReg: 2
		};
		var mer = {
			giorno: mercoledi.toISOString().substring(0, 10).split('-').reverse().join('/'),
			testo: "MERCOLEDI",
			perDB: mercoledi.toISOString().substring(0, 10),
			perReg: 3
		};
		var gio = {
			giorno: giovedi.toISOString().substring(0, 10).split('-').reverse().join('/'),
			testo: "GIOVEDI",
			perDB: giovedi.toISOString().substring(0, 10),
			perReg: 4
		};
		var ven = {
			giorno: venerdi.toISOString().substring(0, 10).split('-').reverse().join('/'),
			testo: "VENERDI",
			perDB: venerdi.toISOString().substring(0, 10),
			perReg: 5
		};
		var sab = {
			giorno: sabato.toISOString().substring(0, 10).split('-').reverse().join('/'),
			testo: "SABATO",
			perDB: sabato.toISOString().substring(0, 10),
			perReg: 6
		};
		var giorni = [lun, mar, mer, gio, ven, sab];
		return giorni;
	};

	return set;
}