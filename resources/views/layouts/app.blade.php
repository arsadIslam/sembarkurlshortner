<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard')</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            margin: 0;
            background: #ffffff;
        }

        .dashboard-container {
            width: 95%;
            margin: 20px auto;
            border: 2px solid #000;
            background: #f2f3f5;
            min-height: 400px;
        }

        .content {
            padding: 20px 30px;
        }

        .section-title {
            color: #0057ff;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .invite-box {
            border: 2px solid #000;
            background: #fff;
            padding: 20px;
            max-width: 900px;
        }

        .form-row {
            display: flex;
            gap: 30px;
            margin-bottom: 20px;
        }

        .form-group {
            flex: 1;
        }

        label {
            display: block;
            font-size: 13px;
            margin-bottom: 6px;
        }

        input,
        select {
            width: 100%;
            padding: 8px 10px;
            border: 2px solid #000;
            font-size: 14px;
        }

        .invite-btn {
            padding: 8px 18px;
            background: #4da3ff;
            border: 2px solid #000;
            font-size: 14px;
            cursor: pointer;
        }

        .invite-btn:hover {
            background: #2f8bff;
        }

        .table-wrapper {
            border: 2px solid #000;
            background: #fff;
            padding: 10px;
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .data-table th,
        .data-table td {
            border: 2px solid #000;
            padding: 8px 10px;
            text-align: left;
            vertical-align: middle;
        }

        .data-table th {
            background: #f2f3f5;
            font-weight: 600;
        }

        .data-table a {
            color: #0057ff;
            text-decoration: none;
        }

        .data-table a:hover {
            text-decoration: underline;
        }

        .truncate {
            max-width: 280px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .empty {
            text-align: center;
            font-style: italic;
            color: #666;
        }
    </style>
</head>

<body>

    <div class="dashboard-container">

        {{-- Navbar --}}
        @include('partials.navbar')

        {{-- Page Content --}}
        <div class="content">
            @yield('content')
        </div>

    </div>

</body>

</html>