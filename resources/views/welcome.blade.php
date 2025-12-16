<x-layouts.main>
    <x-slot:title>Página Principal</x-slot:title>

    <div class="container py-2">
        <h1 class="mb-4 text-center">¡Bienvenido a Parkify!</h1>
        <p class="text-center mb-4">Encontrá los garages más cercanos en el mapa a continuación.</p>

        {{-- Contenedor del mapa --}}
        <div id="map" style="height: 500px; border-radius: 10px;"></div>
    </div>

    {{-- Leaflet CSS y JS --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const map = L.map('map').setView([-34.6037, -58.3816], 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);

            L.marker([-34.6037, -58.3816])
                .addTo(map)
                .bindPopup("<b>Garage Central</b><br>Buenos Aires")
                .openPopup();
        });
    </script>
</x-layouts.main>
