<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sembark URL Shortner - Login</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            margin: 0;
            background: #ffffff;
        }

        /* Main container */
        .login-container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
            border: 2px solid #000;
            background: #f2f3f5;
            min-height: 450px;
        }

        /* Header */
        .header {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            border-bottom: 2px solid orange;
            background: #fff;
        }

        .logo-box {
            border: 2px solid orange;
            padding: 4px 8px;
            margin-right: 10px;
            font-weight: bold;
            color: orange;
        }

        .title {
            font-size: 18px;
            font-weight: 600;
        }

        /* Form area */
        .form-area {
            padding: 40px 50px;
        }

        .form-group {
            margin-bottom: 20px;
            width: 280px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 8px 10px;
            border: 2px solid #000;
            font-size: 14px;
        }

        .login-btn {
            margin-top: 10px;
            padding: 8px 22px;
            background: #4da3ff;
            border: 2px solid #000;
            color: #000;
            font-size: 14px;
            cursor: pointer;
        }

        .login-btn:hover {
            background: #2f8bff;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <!-- Header -->
        <div class="header">
            <span class="logo-box">&gt;URL&lt;</span>
            <span class="title">Sembark URL Shortner</span>
        </div>


        <!-- Form -->
        <div class="form-area">
            @if (session('error'))
                <div style="color: red; margin-bottom: 15px;">
                    {{ session('error') }}
                </div>

            @endif
            @if (session('success'))
                <div style="color: green; margin-bottom: 15px;">
                    {{ session('success') }}
                </div>

            @endif
            <form action="{{ route('login') }}" method="post">
                @csrf
                <div class="form-group">
                    <label>Email</label>
                    <input name="email" type="email" placeholder="e.g. sample@example.com">
                    @error('email')
                        <div style="color: red; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input name="password" type="password" placeholder="**********">
                    @error('password')
                        <div style="color: red; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="login-btn">Login</button>
            </form>
        </div>
    </div>

</body>

</html>