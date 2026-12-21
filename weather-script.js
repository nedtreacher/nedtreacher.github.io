const url =
	'https://api.openweathermap.org/data/2.5/weather';
const apiKey =
	'5a6ede2f8afa2f60585fd6cc6f3cfba0';

$(document).ready(function () {
	weatherFn('Wellington, New Zealand'); // Set Wellington as the initial city
});

async function weatherFn(cName) {
	const temp =
		`${url}?q=${cName}&appid=${apiKey}&units=metric`;
	try {
		const res = await fetch(temp);
		const data = await res.json();
		if (res.ok) {
			weatherShowFn(data);
		} else {
			alert('City not found. Please try again.');
		}
	} catch (error) {
		console.error('Error fetching weather data:', error);
	}
}

function weatherShowFn(data) {
	$('#city-name').text(data.name);
	$('#date').text(moment().
		format('MMMM Do YYYY'));
	$('#temperature').
		html(`${Number(data.main.temp).toFixed(1)}°C`);
	$('#wind-speed').
		html(`Wind Speed: ${Number(data.wind.speed).toFixed(1)} m/s`);
	var iconcode = data.weather[0].icon;
	var iconurl = "http://openweathermap.org/img/w/" + iconcode + ".png";
	$('#weather-icon').
		attr('src', iconurl);
}