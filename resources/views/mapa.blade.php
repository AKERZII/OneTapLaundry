@extends('layouts.app')

@section('titulo', 'Mi Ubicación - Tintorería Profesional')

@section('contenido')
<section class="map-page py-12 bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4">
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
                        Mi Ubicación Actual
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400">
                        Visualiza tu ubicación en tiempo real y encuentra nuestras sucursales más cercanas
                    </p>
                </div>
                <a href="{{ route('inicio') }}" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                    <i class="fas fa-arrow-left mr-2"></i> Volver al inicio
                </a>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <!-- Panel de información -->
            <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                <div class="grid md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">
                            <i class="fas fa-user-location mr-2 text-blue-600"></i>
                            Tu Ubicación
                        </h3>
                        <div class="space-y-3" id="location-info">
                            <div class="flex items-center text-gray-700 dark:text-gray-300">
                                <i class="fas fa-map-marker-alt mr-3 text-red-500"></i>
                                <span id="user-address">Detectando tu ubicación...</span>
                            </div>
                            <div class="flex items-center text-gray-700 dark:text-gray-300">
                                <i class="fas fa-location-crosshairs mr-3 text-green-500"></i>
                                <span id="coordinates">Coordenadas: --</span>
                            </div>
                            <div class="flex items-center text-gray-700 dark:text-gray-300">
                                <i class="fas fa-ruler-combined mr-3 text-purple-500"></i>
                                <span id="accuracy">Precisión: -- metros</span>
                            </div>
                            <div class="flex items-center text-gray-700 dark:text-gray-300">
                                <i class="fas fa-clock mr-3 text-yellow-500"></i>
                                <span id="last-update">Última actualización: --</span>
                            </div>
                        </div>
                        
                        <div class="mt-6">
                            <button id="refresh-location" 
                                    class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 flex items-center">
                                <i class="fas fa-sync-alt mr-2"></i> Actualizar Ubicación
                            </button>
                        </div>
                    </div>
                    
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">
                            <i class="fas fa-info-circle mr-2 text-green-600"></i>
                            Instrucciones
                        </h3>
                        <div class="space-y-4 text-gray-700 dark:text-gray-300">
                            <div class="bg-blue-50 dark:bg-blue-900/30 p-4 rounded-lg">
                                <p class="font-medium mb-2"><i class="fas fa-lock mr-2"></i> Privacidad</p>
                                <p class="text-sm">Tu ubicación solo se muestra en tu navegador. No se almacena en nuestros servidores.</p>
                            </div>
                            <div class="bg-yellow-50 dark:bg-yellow-900/30 p-4 rounded-lg">
                                <p class="font-medium mb-2"><i class="fas fa-exclamation-triangle mr-2"></i> Permisos</p>
                                <p class="text-sm">Asegúrate de permitir el acceso a la ubicación cuando tu navegador lo solicite.</p>
                            </div>
                            <div class="bg-purple-50 dark:bg-purple-900/30 p-4 rounded-lg">
                                <p class="font-medium mb-2"><i class="fas fa-map mr-2"></i> Funcionalidades</p>
                                <p class="text-sm">Haz clic en el mapa para añadir marcadores personalizados.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mapa -->
            <div class="p-6">
                <div id="map" class="h-96 rounded-lg overflow-hidden shadow"></div>
                <div class="mt-4 flex flex-wrap gap-4 justify-center">
                    <button id="center-map" 
                            class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition-colors duration-200 flex items-center">
                        <i class="fas fa-crosshairs mr-2"></i> Centrar en mi ubicación
                    </button>
                    <button id="add-marker" 
                            class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition-colors duration-200 flex items-center">
                        <i class="fas fa-map-pin mr-2"></i> Añadir marcador
                    </button>
                    <button id="clear-markers" 
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors duration-200 flex items-center">
                        <i class="fas fa-trash mr-2"></i> Limpiar marcadores
                    </button>
                </div>
            </div>

            <!-- Sucursales cercanas -->
            <div class="p-6 border-t border-gray-200 dark:border-gray-700">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6">
                    <i class="fas fa-store-alt mr-2 text-blue-600"></i>
                    Sucursales Cercanas a Ti
                </h3>
                <div class="grid md:grid-cols-3 gap-6" id="nearby-stores">
                    <div class="text-center py-8">
                        <i class="fas fa-spinner fa-spin text-3xl text-gray-400 mb-4"></i>
                        <p class="text-gray-600 dark:text-gray-400">Buscando sucursales cercanas...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Variables globales
    let map;
    let userMarker;
    let userCircle;
    let customMarkers = [];
    let watchId = null;
    let userPosition = null;
    
    // Elementos del DOM
    const locationInfo = document.getElementById('location-info');
    const userAddress = document.getElementById('user-address');
    const coordinates = document.getElementById('coordinates');
    const accuracy = document.getElementById('accuracy');
    const lastUpdate = document.getElementById('last-update');
    const nearbyStores = document.getElementById('nearby-stores');
    const refreshBtn = document.getElementById('refresh-location');
    const centerBtn = document.getElementById('center-map');
    const addMarkerBtn = document.getElementById('add-marker');
    const clearMarkersBtn = document.getElementById('clear-markers');
    
    // Inicializar mapa con vista por defecto (México)
    map = L.map('map').setView([19.4326, -99.1332], 10); // Ciudad de México por defecto
    
    // Añadir capa de OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);
    
    // Función para obtener la ubicación del usuario
    function getUserLocation() {
        if (navigator.geolocation) {
            // Mostrar mensaje de carga
            userAddress.textContent = 'Detectando tu ubicación...';
            coordinates.textContent = 'Coordenadas: --';
            accuracy.textContent = 'Precisión: -- metros';
            
            // Solicitar ubicación actual con alta precisión
            navigator.geolocation.getCurrentPosition(
                onLocationSuccess,
                onLocationError,
                {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
            
            // Iniciar seguimiento continuo (opcional)
            watchId = navigator.geolocation.watchPosition(
                onLocationSuccess,
                onLocationError,
                {
                    enableHighAccuracy: true,
                    maximumAge: 30000
                }
            );
            
        } else {
            showError('La geolocalización no es soportada por tu navegador');
        }
    }
    
    // Función de éxito al obtener ubicación
    function onLocationSuccess(position) {
        userPosition = position;
        const lat = position.coords.latitude;
        const lon = position.coords.longitude;
        const acc = position.coords.accuracy;
        
        // Actualizar información en pantalla
        coordinates.textContent = `Coordenadas: ${lat.toFixed(6)}, ${lon.toFixed(6)}`;
        accuracy.textContent = `Precisión: ${Math.round(acc)} metros`;
        lastUpdate.textContent = `Última actualización: ${new Date().toLocaleTimeString()}`;
        
        // Obtener dirección (reverse geocoding)
        getAddressFromCoordinates(lat, lon);
        
        // Actualizar mapa
        updateUserPositionOnMap(lat, lon, acc);
        
        // Buscar sucursales cercanas
        findNearbyStores(lat, lon);
    }
    
    // Función de error al obtener ubicación
    function onLocationError(error) {
        let errorMessage;
        switch(error.code) {
            case error.PERMISSION_DENIED:
                errorMessage = "Permiso de ubicación denegado. Por favor, permite el acceso a la ubicación en la configuración de tu navegador.";
                break;
            case error.POSITION_UNAVAILABLE:
                errorMessage = "Información de ubicación no disponible.";
                break;
            case error.TIMEOUT:
                errorMessage = "La solicitud de ubicación ha expirado.";
                break;
            default:
                errorMessage = "Error desconocido al obtener la ubicación.";
                break;
        }
        showError(errorMessage);
    }
    
    // Función para mostrar errores
    function showError(message) {
        locationInfo.innerHTML = `
            <div class="bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-700 rounded-lg p-4">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-600 dark:text-red-400 mr-3"></i>
                    <div>
                        <h4 class="font-bold text-red-800 dark:text-red-300">Error de ubicación</h4>
                        <p class="text-sm text-red-700 dark:text-red-400 mt-1">${message}</p>
                    </div>
                </div>
            </div>
        `;
    }
    
    // Función para obtener dirección a partir de coordenadas
    async function getAddressFromCoordinates(lat, lon) {
        try {
            const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}&zoom=18&addressdetails=1`);
            const data = await response.json();
            
            if (data && data.display_name) {
                userAddress.textContent = data.display_name;
            } else {
                userAddress.textContent = "Dirección no disponible";
            }
        } catch (error) {
            userAddress.textContent = "No se pudo obtener la dirección";
            console.error("Error obteniendo dirección:", error);
        }
    }
    
    // Función para actualizar la posición en el mapa
    function updateUserPositionOnMap(lat, lon, accuracy) {
        // Eliminar marcador anterior si existe
        if (userMarker) {
            map.removeLayer(userMarker);
        }
        if (userCircle) {
            map.removeLayer(userCircle);
        }
        
        // Crear marcador del usuario
        userMarker = L.marker([lat, lon], {
            icon: L.divIcon({
                html: '<i class="fas fa-user-circle text-blue-600 text-3xl"></i>',
                iconSize: [40, 40],
                className: 'user-marker'
            }),
            zIndexOffset: 1000
        }).addTo(map)
        .bindPopup(`
            <div class="p-2">
                <h3 class="font-bold text-lg mb-1">Tu ubicación</h3>
                <p class="text-sm mb-1">Lat: ${lat.toFixed(6)}</p>
                <p class="text-sm mb-1">Lon: ${lon.toFixed(6)}</p>
                <p class="text-xs text-gray-500">Precisión: ${Math.round(accuracy)}m</p>
            </div>
        `)
        .openPopup();
        
        // Crear círculo de precisión
        userCircle = L.circle([lat, lon], {
            color: '#3b82f6',
            fillColor: '#3b82f6',
            fillOpacity: 0.2,
            radius: accuracy
        }).addTo(map);
        
        // Centrar mapa en la ubicación del usuario
        map.setView([lat, lon], 15);
    }
    
    // Función para encontrar sucursales cercanas (simuladas)
    function findNearbyStores(lat, lon) {
        // Sucursales simuladas
        const stores = [
            {
                name: "Tintorería Centro",
                lat: lat + 0.005,
                lon: lon + 0.005,
                address: "A 1.2 km de tu ubicación",
                phone: "(33) 1234-5678",
                distance: "1.2 km"
            },
            {
                name: "Tintorería Norte",
                lat: lat + 0.01,
                lon: lon - 0.003,
                address: "A 2.1 km de tu ubicación",
                phone: "(33) 9876-5432",
                distance: "2.1 km"
            },
            {
                name: "Tintorería Sur",
                lat: lat - 0.008,
                lon: lon + 0.002,
                address: "A 1.8 km de tu ubicación",
                phone: "(33) 4567-8901",
                distance: "1.8 km"
            }
        ];
        
        // Actualizar la lista de sucursales
        nearbyStores.innerHTML = '';
        
        stores.forEach(store => {
            // Añadir marcador de sucursal en el mapa
            const storeMarker = L.marker([store.lat, store.lon], {
                icon: L.divIcon({
                    html: '<i class="fas fa-store text-green-600 text-2xl"></i>',
                    iconSize: [30, 30],
                    className: 'store-marker'
                })
            }).addTo(map)
            .bindPopup(`
                <div class="p-2">
                    <h3 class="font-bold text-lg mb-1">${store.name}</h3>
                    <p class="text-sm mb-1">${store.address}</p>
                    <p class="text-sm mb-1">Tel: ${store.phone}</p>
                    <p class="text-xs text-gray-500">Distancia: ${store.distance}</p>
                </div>
            `);
            
            // Añadir a la lista de sucursales cercanas
            const storeElement = document.createElement('div');
            storeElement.className = 'bg-gray-50 dark:bg-gray-700 p-4 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors cursor-pointer';
            storeElement.innerHTML = `
                <h4 class="font-bold text-gray-900 dark:text-white mb-2">
                    <i class="fas fa-store text-green-500 mr-2"></i>${store.name}
                </h4>
                <p class="text-sm text-gray-600 dark:text-gray-300 mb-1">${store.address}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">Tel: ${store.phone}</p>
                <div class="mt-2 flex justify-between items-center">
                    <span class="text-xs bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 px-2 py-1 rounded">
                        ${store.distance}
                    </span>
                    <button onclick="map.setView([${store.lat}, ${store.lon}], 16);" 
                            class="text-xs text-blue-600 dark:text-blue-400 hover:underline">
                        Ver en mapa
                    </button>
                </div>
            `;
            nearbyStores.appendChild(storeElement);
        });
    }
    
    // Función para añadir marcador personalizado
    function addCustomMarker(e) {
        const marker = L.marker(e.latlng, {
            icon: L.divIcon({
                html: '<i class="fas fa-map-pin text-purple-600 text-2xl"></i>',
                iconSize: [30, 30],
                className: 'custom-marker'
            }),
            draggable: true
        }).addTo(map)
        .bindPopup(`
            <div class="p-2">
                <h3 class="font-bold text-lg mb-1">Marcador personalizado</h3>
                <p class="text-sm mb-1">Lat: ${e.latlng.lat.toFixed(6)}</p>
                <p class="text-sm mb-1">Lon: ${e.latlng.lng.toFixed(6)}</p>
                <button onclick="removeCustomMarker(this)" 
                        data-lat="${e.latlng.lat}" 
                        data-lng="${e.latlng.lng}"
                        class="mt-2 px-2 py-1 bg-red-500 text-white text-xs rounded hover:bg-red-600">
                    Eliminar
                </button>
            </div>
        `)
        .openPopup();
        
        customMarkers.push(marker);
    }
    
    // Función para eliminar marcador personalizado
    function removeCustomMarker(button) {
        const lat = parseFloat(button.getAttribute('data-lat'));
        const lng = parseFloat(button.getAttribute('data-lng'));
        
        const markerIndex = customMarkers.findIndex(marker => 
            marker.getLatLng().lat === lat && marker.getLatLng().lng === lng
        );
        
        if (markerIndex !== -1) {
            map.removeLayer(customMarkers[markerIndex]);
            customMarkers.splice(markerIndex, 1);
        }
    }
    
    // Función para limpiar todos los marcadores personalizados
    function clearCustomMarkers() {
        customMarkers.forEach(marker => {
            map.removeLayer(marker);
        });
        customMarkers = [];
    }
    
    // Event Listeners
    refreshBtn.addEventListener('click', getUserLocation);
    
    centerBtn.addEventListener('click', () => {
        if (userPosition) {
            map.setView([userPosition.coords.latitude, userPosition.coords.longitude], 15);
        }
    });
    
    addMarkerBtn.addEventListener('click', () => {
        map.once('click', addCustomMarker);
        alert('Haz clic en el mapa para añadir un marcador personalizado');
    });
    
    clearMarkersBtn.addEventListener('click', clearCustomMarkers);
    
    // Inicializar
    getUserLocation();
    
    // Exponer funciones globalmente para los botones
    window.removeCustomMarker = removeCustomMarker;
});
</script>

<style>
.user-marker {
    background: transparent;
    border: none;
}

.store-marker {
    background: transparent;
    border: none;
}

.custom-marker {
    background: transparent;
    border: none;
}

#map {
    z-index: 1;
}

.leaflet-popup-content {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    min-width: 200px;
}

.leaflet-control-zoom {
    margin-top: 10px !important;
    margin-right: 10px !important;
}
</style>
@endsection