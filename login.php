
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DEV ACCESS | Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
            background:
                radial-gradient(circle at 15% 20%, #1e3a65 0, transparent 35%),
                radial-gradient(circle at 85% 85%, #172554 0, transparent 35%),
                #080d19;
            color: #fff;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 430px;
        }

        .brand {
            text-align: center;
            margin-bottom: 30px;
        }

        .brand-icon {
            width: 75px;
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto auto 15px;
            border-radius: 22px;
            background: #1e3a5f;
            color: #60a5fa;
            font-size: 32px;
            box-shadow: 0 0 35px #2563eb33;
        }

        .brand h2 {
            font-weight: 800;
            letter-spacing: 3px;
        }

        .brand p {
            color: #94a3b8;
            font-size: 12px;
            letter-spacing: 3px;
        }

        .login-card {
            background: rgba(21, 31, 50, .94);
            border: 1px solid #334155;
            border-radius: 20px;
            padding: 38px;
            box-shadow: 0 25px 70px #00000055;
        }

        .login-card h4 {
            font-weight: 700;
        }

        .description {
            color: #94a3b8;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-label {
            color: #cbd5e1;
            font-size: 13px;
            font-weight: 600;
        }

        .input-group {
            background: #0b1120;
            border: 1px solid #334155;
            border-radius: 10px;
            overflow: hidden;
        }

        .input-group-text {
            background: transparent;
            border: none;
            color: #64748b;
            padding-left: 15px;
        }

        .form-control {
            background: transparent;
            border: none;
            color: white;
            padding: 13px 10px;
            box-shadow: none !important;
        }

        .form-control:focus {
            background: transparent;
            color: white;
        }

        .form-control::placeholder {
            color: #64748b;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #2563eb, #3b82f6);
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: 700;
            letter-spacing: 1px;
            transition: .3s;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px #2563eb55;
            color: white;
        }

        .footer {
            text-align: center;
            color: #64748b;
            font-size: 12px;
            margin-top: 25px;
        }

        .demo {
            color: #60a5fa;
            font-size: 12px;
            text-align: center;
            margin-top: 20px;
        }

        .message {
            display: none;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="brand">
        <div class="brand-icon">
            <i class="fa-solid fa-shield-halved"></i>
        </div>

        <h2>DEV ACCESS</h2>
        <p>SISTEMA DE AUTENTICACIÓN</p>
    </div>

    <div class="login-card">

        <h4>Bienvenido nuevamente</h4>

        <p class="description">
            Ingresa tus credenciales para acceder al sistema.
        </p>

        <div id="message" class="alert alert-success message">
            <i class="fa-solid fa-circle-check"></i>
            Acceso de demostración exitoso.
        </div>

        <form id="loginForm">

            <div class="mb-4">
                <label class="form-label">Usuario</label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fa-solid fa-user"></i>
                    </span>

                    <input type="text"
                           class="form-control"
                           placeholder="Ingresa tu usuario"
                           required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Contraseña</label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="fa-solid fa-lock"></i>
                    </span>

                    <input type="password"
                           id="password"
                           class="form-control"
                           placeholder="Ingresa tu contraseña"
                           required>

                    <button type="button"
                            class="input-group-text"
                            onclick="togglePassword()">
                        <i class="fa-solid fa-eye" id="eye"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between mb-4">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input">
                    <label class="form-check-label text-secondary small">
                        Recordarme
                    </label>
                </div>

                <a href="#" class="text-info small text-decoration-none">
                    ¿Olvidaste tu contraseña?
                </a>
            </div>

            <button type="submit" class="btn btn-login">
                INICIAR SESIÓN
                <i class="fa-solid fa-arrow-right ms-2"></i>
            </button>

        </form>

        <div class="demo">
            <i class="fa-solid fa-circle-info"></i>
            Acceso de demostración · Sin autenticación real
        </div>

    </div>

    <div class="footer">
        © 2026 DEV ACCESS · TODOS LOS DERECHOS RESERVADOS
    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const eye = document.getElementById('eye');

        if (password.type === 'password') {
            password.type = 'text';
            eye.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            password.type = 'password';
            eye.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    document.getElementById('loginForm').addEventListener('submit', function(e) {
        e.preventDefault();

        document.getElementById('message').style.display = 'block';

        setTimeout(() => {
            document.getElementById('message').style.display = 'none';
        }, 4000);
    });
</script>

</body>
</html>
