@extends('layouts.app')

@section('title', 'Helmet Logs')
@section('header_title', '📜 Helmet Logs')
@section('header_subtitle', 'Riwayat data yang disimpan ke MySQL')

@section('content')
    <div class="card">
        <div class="card-title">
            <span class="card-icon">📊</span> Riwayat Data
        </div>

        <div class="info-text" style="margin-bottom:10px;">
            Halaman ini menampilkan data yang diambil dari Firebase lalu disimpan ke MySQL melalui command <code>helmet:sync-firebase</code>.
        </div>

        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; font-size:0.85em; background:#020617; color:#e5e7eb;">
                <thead>
                    <tr style="background:#111827; color:#e5e7eb;">
                        <th style="padding:8px; border:1px solid #1f2937;">#</th>
                        <th style="padding:8px; border:1px solid #1f2937;">Waktu</th>
                        <th style="padding:8px; border:1px solid #1f2937;">Lock</th>
                        <th style="padding:8px; border:1px solid #1f2937;">Helmet Worn</th>
                        <th style="padding:8px; border:1px solid #1f2937;">Temp (°C)</th>
                        <th style="padding:8px; border:1px solid #1f2937;">Humidity (%)</th>
                        <th style="padding:8px; border:1px solid #1f2937;">Accident</th>
                        <th style="padding:8px; border:1px solid #1f2937;">Lat</th>
                        <th style="padding:8px; border:1px solid #1f2937;">Lng</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($logs as $log)
                    <tr style="background:#020617;">
                        <td style="padding:6px; border:1px solid #1f2937;">{{ $log->id }}</td>
                        <td style="padding:6px; border:1px solid #1f2937;">{{ $log->created_at }}</td>
                        <td style="padding:6px; border:1px solid #1f2937;">{{ $log->lock_status }}</td>
                        <td style="padding:6px; border:1px solid #1f2937;">
                            {{ $log->helmet_worn ? 'YES' : 'NO' }}
                        </td>
                        <td style="padding:6px; border:1px solid #1f2937;">{{ $log->temperature }}</td>
                        <td style="padding:6px; border:1px solid #1f2937;">{{ $log->humidity }}</td>
                        <td style="padding:6px; border:1px solid #1f2937;">
                            {{ $log->accident_detected ? 'ACCIDENT' : 'SAFE' }}
                        </td>
                        <td style="padding:6px; border:1px solid #1f2937;">{{ $log->latitude }}</td>
                        <td style="padding:6px; border:1px solid #1f2937;">{{ $log->longitude }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="padding:10px; text-align:center; border:1px solid #1f2937; background:#020617;">
                            Belum ada data. Jalankan <code>php artisan helmet:sync-firebase</code> dulu.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>


        <div style="margin-top:10px; font-size: 13px; text-align:center;">
            {{ $logs->links('vendor.pagination.bootstrap-5') }}
        </div>

    </div>
@endsection
