class WeatherDashboard {
    constructor() {
        this.apiUrl = '../api/get_weather.php';
        this.currentCity = 'Paris';
        this.savedCities = this.loadSavedCities();
        this.init();
    }

    init() {
        this.setupEventListeners();
        this.loadWeather('Paris');
        this.renderSavedCities();
    }

    setupEventListeners() {
        // Search
        document.getElementById('searchBtn').addEventListener('click', () => this.handleSearch());
        document.getElementById('cityInput').addEventListener('keypress', (e) => {
            if (e.key === 'Enter') this.handleSearch();
        });

        // Geolocation
        document.getElementById('locationBtn').addEventListener('click', () => this.getUserLocation());

        // Auto-complete
        document.getElementById('cityInput').addEventListener('input', (e) => this.showSuggestions(e.target.value));
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.search-section')) {
                document.getElementById('suggestions').innerHTML = '';
            }
        });
    }

    async handleSearch() {
        const city = document.getElementById('cityInput').value.trim();
        if (city)