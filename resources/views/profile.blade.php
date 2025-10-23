@extends('layouts.app')

@section('title', 'Profil')

@section('content')
<div class="d-flex justify-content-center">
    <div class="card shadow-sm text-center" style="max-width: 600px; width: 100%;">
        <div class="card-header bg-white border-bottom-0">
            <h5 class="fw-bold mb-0 text-primary">Profil Pengguna</h5>
        </div>

        <div class="card-body">
            <div class="text-center mb-4">
                <img src="https://static.vecteezy.com/system/resources/previews/002/318/271/original/user-profile-icon-free-vector.jpg"
                     alt="Profile"
                     class="img-fluid rounded-circle shadow-sm"
                     style="max-width: 150px;">
            </div>

            <div class="text-start mx-auto" style="max-width: 400px;">
                <table class="table border-0">
                    <tbody>
                        <tr>
                            <td style="width: 140px;"><strong>Username</strong></td>
                            <td style="width: 10px;">:</td>
                            <td>{{ $username ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Status Akun</strong></td>
                            <td>:</td>
                            <td>{{ $profile['status'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>No Telepon</strong></td>
                            <td>:</td>
                            <td>{{ $profile['telepon'] }}</td>
                        </tr>
                        <tr>
                            <td><strong>Usia</strong></td>
                            <td>:</td>
                            <td>{{ $profile['usia'] }} tahun</td>
                        </tr>
                        <tr>
                            <td><strong>Bergabung</strong></td>
                            <td>:</td>
                            <td>{{ $profile['bergabung'] }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection