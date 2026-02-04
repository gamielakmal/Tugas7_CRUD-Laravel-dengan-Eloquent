<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Perpustakaan')</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <script src="{{ asset('assets/js/bootstrap.js') }}"></script>

    <style>
        body {
            background-color: #f1f5f9;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .navbar {
            background: linear-gradient(90deg, #0D1A63, #007BFF);
            border-radius: 0 0 16px 16px;
            padding: 12px 0;
        }

        .navbar-brand {
            font-weight: 600;
            letter-spacing: 0.5px;
            color: #ffffff
        }

        .navbar-brand:hover {
            color: #FFFAFA;
        }

        .nav-link {
            color: #e0e7ff !important;
            margin-left: 12px;
            padding: 6px 12px;
            border-radius: 8px;
            transition: 0.2s;
        }

        .nav-link:hover {
            background-color: rgba(255,255,255,0.15);
            text-decoration: none;
        }

        .content {
            padding: 40px 20px;
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        }

        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            border-radius: 16px 16px 0 0;
            padding: 20px 24px;
        }

        .card-header h5,
        .card-header h3 {
            margin: 0;
            font-weight: 600;
            color: #1f2937;
        }

        .card-body {
            padding: 24px;
        }

        .btn {
            border-radius: 10px;
            padding: 8px 16px;
        }

        .btn-primary {
            background-color: #007BFF;
            border: none;
        }

        .btn-primary:hover {
            background-color: #1d4ed8;
        }

        .btn-sm {
            padding: 4px 10px;
            font-size: 12px;
        }


        .table {
            border-collapse: collapse;
            width: 100%;
        }

        .table thead th {
            background-color: #f8fafc;
            color: #1e3a8a;
            font-weight: 600;
            font-size: 14px;
            padding: 14px 16px;
            border-bottom: 2px solid #e0e7ff;
        }

        .table-fixed {
            table-layout: fixed;
            width: 100%;
        }

        .table-fixed th,
        .table-fixed td {
            vertical-align: middle;
        }


        .table tbody tr {
            background-color: #ffffff;
            border-bottom: 1px solid #eef2ff;
            transition: background-color 0.2s ease;
        }

        .table tbody tr:hover {
            background-color: #f5f9ff;
        }

        .table tbody td {
            padding: 14px 16px;
            color: #1f2937;
            font-size: 14px;
            vertical-align: middle;
        }

        .table td:last-child {
            text-align: center;
            white-space: nowrap;
        }

    </style>

</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="/">PERPUSTAKAAN</a>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/perpustakaan">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/siswa">Siswa</a></li>
                <li class="nav-item"><a class="nav-link" href="/petugas">Petugas</a></li>
                <li class="nav-item"><a class="nav-link" href="/penerbit">Penerbit</a></li>
                <li class="nav-item"><a class="nav-link" href="/penulis">Penulis</a></li>
                <li class="nav-item"><a class="nav-link" href="/buku">Buku</a></li>
                <li class="nav-item"><a class="nav-link" href="/pinjam">Pinjam</a></li>
            </ul>
        </div>
    </nav>

    <div class="content">
        @yield('content')
    </div>

</body>
</html>
