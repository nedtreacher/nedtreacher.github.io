const url =
	'https://api.openweathermap.org/data/2.5/weather';
const apiKey =
	'5a6ede2f8afa2f60585fd6cc6f3cfba0';

$(document).ready(function () {
	weatherShowFn('Wellington'); // Set Wellington as the initial city
});

function weatherShowFn(data) {
	$('#city-name').text(data.name);
	$('#date').text(moment().
		format('MMMM Do YYYY, h:mm:ss a'));
	$('#temperature').
		html(`${data.main.temp}°C`);
	$('#description').
		text(data.weather[0].description);
	$('#wind-speed').
		html(`Wind Speed: ${data.wind.speed} m/s`);
	$('#weather-icon').
		attr('src',
			`...`);
}