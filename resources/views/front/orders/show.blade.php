<x-front-layout title="Order Details">
    <x-slot:breadcrumb>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-6 col-12">
                    <div class="breadcrumbs-content">
                        <h1 class="page-title">Order # {{ $order->number }}</h1>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-12">
                    <ul class="breadcrumb-nav">
                        <li><a href="{{ route('home') }}"><i class="lni lni-home"></i> Home</a></li>
                        <li><a href="#">Orders</a></li>
                        <li>Order # {{ $order->number }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </x-slot:breadcrumb>

    <section class="checkout-wrapper section">
        <div class="container">
            <div id="map" style="height: 50vh;"></div>
        </div>
    </section>
    <script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
    <script>
        // Enable pusher logging - don't include this in production
        Pusher.logToConsole = true;

        var pusher = new Pusher('3adf8a36dde2b2a26b18', {
            cluster: 'ap2'
        });

        var channel = pusher.subscribe('deliveries');
        channel.bind('location-updated', function(data) {
                var marker = L.marker([lat: data.lat, lng: data.lng]).addTo(map);
        marker.bindPopup("Order # {{ $order->number }}").openPopup();
           
        });
    </script>


    <!-- Include Leaflet CSS and JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <script>
        // Initialize the map
        var map = L.map('map').setView([51.5074, -0.1278], 13); // Example: London coordinates

        // Set the map tile layer (use OpenStreetMap tiles)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Add a marker at the center of the map
        var marker = L.marker([51.5074, -0.1278]).addTo(map);
        marker.bindPopup("Order # {{ $order->number }}").openPopup();
    </script>
</x-front-layout>