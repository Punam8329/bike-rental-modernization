<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Bike Rental Login</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Font Awesome -->

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Custom CSS -->

    <link rel="stylesheet"
          href="public/assets/css/style.css">

    <style>

        body {

            background: linear-gradient(
                135deg,
                #4facfe 0%,
                #00f2fe 100%
            );

            min-height: 100vh;

            display: flex;

            align-items: center;

            justify-content: center;

            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {

            width: 100%;
            max-width: 450px;

            background: white;

            border-radius: 25px;

            overflow: hidden;

            box-shadow:
                0 20px 60px rgba(0,0,0,0.2);

            animation: fadeIn 0.5s ease;
        }

        .login-header {

            background: linear-gradient(
                135deg,
                #4facfe,
                #00f2fe
            );

            color: white;

            padding: 40px 30px;

            text-align: center;
        }

        .login-header i {

            font-size: 60px;

            margin-bottom: 15px;
        }

        .login-header h2 {

            font-weight: 700;

            margin-bottom: 10px;
        }

        .login-body {

            padding: 40px 35px;
        }

        .form-control {

            height: 55px;

            border-radius: 12px;

            border: 1px solid #ddd;

            padding-left: 45px;
        }

        .input-group {

            position: relative;

            margin-bottom: 25px;
        }

        .input-group i {

            position: absolute;

            top: 18px;
            left: 15px;

            color: #999;

            z-index: 10;
        }

        .login-btn {

            height: 55px;

            border-radius: 12px;

            border: none;

            background: linear-gradient(
                135deg,
                #4facfe,
                #00f2fe
            );

            color: white;

            font-weight: 600;

            font-size: 18px;

            transition: 0.3s;
        }

        .login-btn:hover {

            transform: translateY(-2px);

            box-shadow:
                0 10px 20px rgba(0,0,0,0.15);
        }

        .login-footer {

            text-align: center;

            margin-top: 25px;

            color: #777;

            font-size: 14px;
        }

        @keyframes fadeIn {

            from {

                opacity: 0;
                transform: translateY(20px);
            }

            to {

                opacity: 1;
                transform: translateY(0);
            }
        }

    </style>

</head>

<body>

<div class="login-card">

    <div class="login-header">

        <i class="fa-solid fa-bicycle"></i>

        <h2>Bike Rental Admin</h2>

        <p>
            Modern Rental Management System
        </p>

    </div>

    <div class="login-body">

        <?php if(isset($_SESSION['error'])): ?>

            <div class="alert alert-danger">

                <?= $_SESSION['error']; ?>

            </div>

        <?php unset($_SESSION['error']); endif; ?>

        <form method="POST"
              action="?page=authenticate">

            <div class="input-group">

                <i class="fa-solid fa-envelope"></i>

                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="Enter Email"
                       required>

            </div>

            <div class="input-group">

                <i class="fa-solid fa-lock"></i>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Enter Password"
                       required>

            </div>

            <button class="btn login-btn w-100">

                <i class="fa-solid fa-right-to-bracket"></i>

                Login

            </button>

        </form>

        <div class="login-footer">

            <p>

                Demo Login Credentials

            </p>

            <strong>

                admin@gmail.com / 123456

            </strong>

        </div>

    </div>

</div>

</body>
</html>

