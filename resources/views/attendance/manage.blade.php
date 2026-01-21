@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Attendance</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2">
                                <a href="javascript:void(0);"><i class="bx bx-home-alt"></i></a>
                            </span>Attendance
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="card shadow-lg">
            <div class="card-body text-center">
                <button class="btn btn-primary btn-sm" id="attendanceBtn" 
                    @if(!$department) disabled @endif>
                    <i class="bx bx-check-circle"></i> Mark Your Attendance
                </button>
            </div>
            <div class="card-body p-3 cardindex">
                <div id="map" class="rounded" style="height: 400px; width: 100%;"></div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    const departmentLat = {{ $department->latitude ?? 0 }};
    const departmentLng = {{ $department->longitude ?? 0 }};
    const allowedDistance = 100;
    const departmentActive = {{ $department ? 'true' : 'false' }};

    let userLat = null;
    let userLng = null;
    let isFirstLocationSet = false;

    if (!departmentActive) {
        Swal.fire({
            icon: 'error',
            title: 'Department Inactive',
            text: 'Your department is inactive. Attendance marking is disabled.',
        });
    }

    const map = L.map('map').setView([departmentLat, departmentLng], 16);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    const departmentCircle = L.circle([departmentLat, departmentLng], {
        color: 'blue',
        fillColor: '#cce5ff',
        fillOpacity: 0.4,
        radius: allowedDistance
    }).addTo(map);

    const departmentMarker = L.marker([departmentLat, departmentLng], {
        icon: L.icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/512/684/684908.png',
            iconSize: [40, 40],
            iconAnchor: [20, 40],
            popupAnchor: [0, -40]
        })
    }).addTo(map).bindPopup(`<b>Attendance Center</b><br>Latitude: ${departmentLat}<br>Longitude: ${departmentLng}`);

    const userMarker = L.marker([0, 0], {
        icon: L.icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/512/2919/2919906.png',
            iconSize: [35, 35],
            iconAnchor: [17, 35],
            popupAnchor: [0, -35]
        })
    }).addTo(map);

    function getDistance(lat1, lon1, lat2, lon2) {
        const R = 6371e3;
        const φ1 = lat1 * Math.PI / 180;
        const φ2 = lat2 * Math.PI / 180;
        const Δφ = (lat2 - lat1) * Math.PI / 180;
        const Δλ = (lon2 - lon1) * Math.PI / 180;

        const a = Math.sin(Δφ / 2) * Math.sin(Δφ / 2) +
            Math.cos(φ1) * Math.cos(φ2) *
            Math.sin(Δλ / 2) * Math.sin(Δλ / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

        return R * c;
    }

    function updateLocation(position) {
        userLat = position.coords.latitude;
        userLng = position.coords.longitude;
        const accuracy = position.coords.accuracy;

        console.log(`User Location: ${userLat}, ${userLng} (Accuracy: ${accuracy} meters)`);

        if (!isFirstLocationSet) {
            isFirstLocationSet = true;
            if (departmentActive) {
                document.getElementById('attendanceBtn').disabled = false;
            }
            map.setView([userLat, userLng], 16);
        }

        userMarker.setLatLng([userLat, userLng]);
        userMarker.bindPopup(`<b>You are here:</b><br>Latitude: ${userLat}<br>Longitude: ${userLng}`).openPopup();
    }

    function handleLocationError(error) {
        console.error("Geolocation error:", error);
        Swal.fire({
            icon: 'error',
            title: 'Location Error',
            text: 'Error getting location. Please enable GPS and try again.',
        });
    }

    if (navigator.geolocation) {
        navigator.geolocation.watchPosition(updateLocation, handleLocationError, {
            enableHighAccuracy: true,
            timeout: 10000,
            maximumAge: 0
        });
    }

    document.getElementById('attendanceBtn').addEventListener('click', function () {
        if (!departmentActive) {
            Swal.fire({
                icon: 'error',
                title: 'Attendance Denied',
                text: 'Your department is inactive.',
            });
            return;
        }

        if (userLat !== null && userLng !== null) {
            const distance = getDistance(userLat, userLng, departmentLat, departmentLng);

            if (distance > allowedDistance) {
                Swal.fire({
                    icon: 'error',
                    title: 'Attendance Denied',
                    text: `You are outside the allowed range (${allowedDistance} meters).`,
                });
                return;
            }

            Swal.fire({
                icon: 'success',
                title: 'Attendance Marked',
                text: 'Your attendance has been successfully recorded.',
                confirmButtonText: 'OK'
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Location Not Found',
                text: 'Waiting for location. Please enable GPS and try again.',
            });
        }
    });
</script>
@endsection
