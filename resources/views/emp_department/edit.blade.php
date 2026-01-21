@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Employee Department</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Department
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit Employee Department</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('update_emp_department') }}" class="g-3 app-form" id="form-validation">
                            @csrf
                            <input type="hidden" name="id" value="{{ $emp_department->id }}">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Department Name</label>
                                        <input type="text" name="dep_name" class="form-control" placeholder="Enter Department Name" value="{{$emp_department->dep_name }}">
                                        <span class="text-danger">{{ $errors->first('dep_name') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Latitude</label>
                                        <input type="text" id="latitude" name="latitude" class="form-control" placeholder="Enter Latitude" value="{{$emp_department->latitude }}">
                                        <span class="text-danger">{{ $errors->first('latitude') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Longitude</label>
                                        <input type="text" id="longitude" name="longitude" class="form-control" placeholder="Enter Longitude" value="{{ $emp_department->longitude }}">
                                        <span class="text-danger">{{ $errors->first('longitude') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Distance (Meters)</label>
                                        <input type="text" id="distance" name="distance" class="form-control" placeholder="Enter distance" value="{{ $emp_department->distance }}">
                                        <span class="text-danger" id="distance-error"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select">
                                        <option selected disabled>- Select Status -</option>
                                        <option value="1" {{ old('status', $emp_department->status) == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', $emp_department->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    <span class="text-danger">{{ $errors->first('status') }}</span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <div id="map" style="height: 400px; margin-top: 20px;"></div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="text-end">
                                    <button type="submit" class="btn btn-sm btn-success" id="submit-btn"><i class='bx bx-check-circle'></i> Update</button>
                                    <button type="button" class="btn btn-sm btn-secondary" 
                                        onclick="window.location='{{ route('emp_department') }}'"><i class="bx bxs-message-square-x"></i> Cancel</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                function (position) {
                    var lat = position.coords.latitude;
                    var lng = position.coords.longitude;
                    updateFormFields(lat, lng);
                },
                function (error) {
                    console.error("Geolocation error:", error);
                    getLatLongFromIP();
                }
            );
        } else {
            console.log("Geolocation is not supported by this browser.");
            getLatLongFromIP();
        }
    }

    async function getLatLongFromIP() {
        try {
            const response = await fetch("https://ipinfo.io/json?token=YOUR_TOKEN");
            const data = await response.json();
            if (data.loc) {
                const [lat, lng] = data.loc.split(",");
                updateFormFields(parseFloat(lat), parseFloat(lng));
            } else {
                console.error("Could not retrieve location from IP.");
            }
        } catch (error) {
            console.error("Error fetching location from IP:", error);
        }
    }

    function updateFormFields(lat, lng) {
        document.getElementById("latitude").value = lat;
        document.getElementById("longitude").value = lng;
        updateMap(lat, lng);
        calculateDistance(lat, lng);
    }

    var map = L.map("map").setView([30.3753, 69.3451], 10);
    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        attribution: "© OpenStreetMap contributors",
        maxZoom: 25
    }).addTo(map);

    var marker = L.marker([30.3753, 69.3451], { draggable: true }).addTo(map);
    marker.on("dragend", function (e) {
        var latlng = marker.getLatLng();
        updateFormFields(latlng.lat, latlng.lng);
    });

    function updateMap(lat, lng) {
        var newLatLng = new L.LatLng(lat, lng);
        marker.setLatLng(newLatLng);
        map.setView(newLatLng, 15);
    }

    function calculateDistance(lat, lng) {
        const officeLat = 30.3753;
        const officeLng = 69.3451;
        const distance = getDistanceFromLatLonInMeters(officeLat, officeLng, lat, lng);
        document.getElementById("distance").value = distance.toFixed(2);
    }

    function getDistanceFromLatLonInMeters(lat1, lon1, lat2, lon2) {
        var R = 6371000;
        var dLat = deg2rad(lat2 - lat1);
        var dLon = deg2rad(lon2 - lon1);
        var a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(deg2rad(lat1)) * Math.cos(deg2rad(lat2)) *
                Math.sin(dLon / 2) * Math.sin(dLon / 2);
        var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
    }

    function deg2rad(deg) {
        return deg * (Math.PI / 180);
    }

    getLocation();
</script>
@endsection

