const apiKey = "e295396c5b7e53b547b77ec8159b8191";  // Your OpenWeatherMap API key
const apiUrl = "https://api.openweathermap.org/data/2.5/weather?q={city_name}&appid=" + apiKey + "&units=metric";

// Function to search the city
function searchCity() {
    const cityName = document.getElementById("cityInput").value.trim();
    if (cityName) {
        const url = apiUrl.replace("{city_name}", cityName);  // Replace placeholder with actual city name
        fetchWeather(url);  // Fetch weather data
    } else {
        alert("Please enter a city name.");
    }
}

// Function to fetch weather data from the OpenWeatherMap API
async function fetchWeather(url) {
    try {
        const response = await fetch(url);
        const data = await response.json();

        // Check if city was found
        if (data.cod === "404") {
            alert("City not found.");
            return;
        }

        // Extract relevant data from the API response
        const city = data.name;
        const date = new Date();
        const formattedDate = `${date.toDateString()}, ${date.toLocaleTimeString()}`;
        const mainCondition = data.weather[0].main;
        const weatherCondition = data.weather[0].description;
        const iconUrl = `https://openweathermap.org/img/wn/${data.weather[0].icon}.png`;
        const temperature = data.main.temp;
        const pressure = data.main.pressure;
        const humidity = data.main.humidity;
        const windSpeed = data.wind.speed;
        const windDirection = data.wind.deg;

        // Update the HTML with the fetched data
        document.getElementById('cityName').textContent = city;
        document.getElementById('date').textContent = formattedDate;
        document.getElementById('mainCondition').textContent = mainCondition;
        document.getElementById('weatherCondition').textContent = weatherCondition;
        document.getElementById('weatherIcon').src = iconUrl;
        document.getElementById('temperature').textContent = `${temperature} °C`;
        document.getElementById('pressure').textContent = `${pressure} hPa`;
        document.getElementById('humidity').textContent = `${humidity} %`;
        document.getElementById('windSpeed').textContent = `${windSpeed} m/s`;
        document.getElementById('windDirection').textContent = `${windDirection}°`;
    } catch (error) {
        console.error("Error fetching weather data:", error);
        alert("Failed to fetch weather data.");
    }
}

// Fetch weather data for default city (Kathmandu) on page load
window.onload = () => {
    const defaultCityUrl = apiUrl.replace("{city_name}", "Kathmandu");
    fetchWeather(defaultCityUrl);
};
