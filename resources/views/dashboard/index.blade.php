@extends('layouts.app')

@section('title', 'Sentry Helmet Dashboard')
@section('header_title', 'Sentry Helmet Dashboard')
@section('header_subtitle', 'Real-time monitoring & control (ESP32 + Firebase + Laravel)')

@section('content')
    <div id="alert" class="alert"></div>

    <div class="grid">
        {{-- Lock Status --}}
        <div class="card">
            <div class="card-title">
                <span class="card-icon">🔐</span> Lock Status
            </div>
            <div class="sensor-value" id="lockStatus">LOCKED</div>
            <div class="status-badge status-locked" id="lockBadge">LOCKED</div>
            <div class="button-group">
                <button class="btn btn-unlock" onclick="sendCommand('UNLOCKED')">Unlock</button>
                <button class="btn btn-lock" onclick="sendCommand('LOCKED')">Lock</button>
            </div>
        </div>

        {{-- Helmet Status --}}
        <div class="card">
            <div class="card-title">
                <span class="card-icon">🏍️</span> Helmet Status
            </div>
            <div class="sensor-value" id="helmetStatus">NOT WORN</div>
            <div class="status-badge status-inactive" id="helmetBadge">NOT WORN</div>
            <div class="info-text">
                <span class="status-indicator status-offline" id="helmetIndicator"></span>
                <span id="helmetText">No helmet detected</span>
            </div>
        </div>

        {{-- Temperature --}}
        <div class="card">
            <div class="card-title">
                <span class="card-icon">🌡️</span> Temperature
            </div>
            <div class="sensor-value" id="temperature">--</div>
            <div class="sensor-unit">°C</div>
            <div class="info-text" id="tempInfo">Waiting for data...</div>
        </div>

        {{-- Humidity --}}
        <div class="card">
            <div class="card-title">
                <span class="card-icon">💧</span> Humidity
            </div>
            <div class="sensor-value" id="humidity">--</div>
            <div class="sensor-unit">%</div>
            <div class="info-text" id="humidityInfo">Waiting for data...</div>
        </div>

        {{-- Accident --}}
        <div class="card">
            <div class="card-title">
                <span class="card-icon">⚠️</span> Accident Detection
            </div>
            <div class="sensor-value" id="accidentStatus">SAFE</div>
            <div class="status-badge status-active" id="accidentBadge">SAFE</div>
            <div class="info-text" id="accidentInfo">No accident detected</div>
        </div>

        {{-- Temperature & Humidity Chart --}}
        <div class="card location-card">
            <div class="card-title">
                <span class="card-icon">📈</span> Suhu & Kelembapan (Realtime)
            </div>
            <div style="width:100%; height:260px;">
                <canvas id="tempHumidityChart"></canvas>
            </div>
        </div>

        {{-- GPS + Map --}}
        <div class="card location-card">
            <div class="card-title">
                <span class="card-icon">📍</span> GPS Location
            </div>
            <div class="info-text">
                Latitude: <span id="latitude">--</span><br>
                Longitude: <span id="longitude">--</span>
            </div>
            <div class="map-container" id="map"></div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/dashboard.js') }}"></script>
@endpush
