<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: #30363d;
            color: white;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
        }

        .sidebar-logo {
            height: 58px;
            display: flex;
            align-items: center;
            padding: 0 24px;
            font-size: 22px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar-menu {
            padding: 20px 10px;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #cfd4da;
            text-decoration: none;
            padding: 12px 18px;
            border-radius: 6px;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: #4b5158;
            color: white;
        }

        .main-content {
            margin-left: 260px;
            width: calc(100% - 260px);
        }

        .topbar {
            height: 58px;
            background: white;
            border-bottom: 1px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
        }

        .content {
            padding: 28px;
        }

        .page-header {
            background: white;
            border-radius: 22px;
            padding: 28px 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .filter-box {
            background: white;
            border-radius: 22px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }

        .table-box {
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .btn-dark-custom {
            background: #111827;
            color: white;
            border-radius: 12px;
            padding: 10px 18px;
        }

        .btn-dark-custom:hover {
            background: #1f2937;
            color: white;
        }

        .form-control,
        .form-select {
            height: 48px;
            border-radius: 12px;
        }

        table th {
            color: #344054;
            font-size: 14px;
            padding: 20px !important;
        }

        table td {
            padding: 18px 20px !important;
            vertical-align: middle;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
    </style>
</head>
<body>

<div class="admin-wrapper">

    @include('admin.layouts.partials.sidebar')

    <div class="main-content">

        @include('admin.layouts.partials.header')

        <div class="content">
            @include('admin.layouts.partials.message')
            @yield('content')
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>