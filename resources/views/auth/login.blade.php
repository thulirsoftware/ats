<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body,
        html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container-fluid {
            height: 100vh;
            display: flex;
            padding: 0;
        }

        /* Left Section */
        .left-section {
            flex: 1;
            background: linear-gradient(45deg, #ff0066, #6600ff, #00ccff, #ff6600);
            background-size: 400% 400%;
            animation: gradientMove 15s ease infinite;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .left-section img {
            width: 100%;
            
            height: -webkit-fill-available;
            object-fit: ;
            animation: fadeIn 2s ease forwards;
            opacity: 0;
        }

        @keyframes gradientMove {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }

        /* Right Section */
        .right-section {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #fff;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 30px;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            animation: fadeInRight 1s ease forwards;
            opacity: 0;
        }

        @keyframes fadeInRight {
            from {
                transform: translateX(50px);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .form-control:focus {
            border-color: #6600ff;
            box-shadow: 0 0 8px rgba(102, 0, 255, 0.3);
        }

        .btn-primary {
            background-color: #003737;
            border-color: #003737;
        }

        .btn-primary:hover {
            background-color: #003737;
            border-color: #003737;
        }

        .btn-outline-secondary img {
            vertical-align: middle;
            margin-right: 6px;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .left-section {
                display: none;
            }

            .right-section {
                flex: 1 0 100%;
                padding: 40px 20px;
            }
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <!-- Left Section -->
        <div class="left-section">
            <img src="{{ asset('images/login-left.png') }}" alt="Illustration">
        </div>

        <!-- Right Section -->
        <div class="right-section">
            <div class="login-card">
                <h3 class="text-center mb-4 fw-bold">ATS Admin</h3>

                <!-- Display errors if any -->
                @if($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" class="form-control" name="email" placeholder="Enter your email"
                            required autofocus>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" class="form-control" name="password"
                            placeholder="Enter your password" required>
                    </div>

                    

                    <button type="submit" class="btn btn-primary w-100">Sign In</button>

                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>