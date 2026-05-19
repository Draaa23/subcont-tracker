<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Subcont System</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            height:100vh;
            background:
                linear-gradient(
                    135deg,
                    #0f172a,
                    #1e293b,
                    #111827
                );

            display:flex;
            align-items:center;
            justify-content:center;
            overflow:hidden;
        }

        .container{
            width:1100px;
            height:620px;
            background:rgba(255,255,255,0.08);
            border:1px solid rgba(255,255,255,0.12);
            backdrop-filter:blur(18px);
            border-radius:28px;
            overflow:hidden;
            display:flex;
            box-shadow:
                0 25px 60px rgba(0,0,0,0.45);
        }

        .left{
            flex:1;
            padding:70px;
            color:white;
            display:flex;
            flex-direction:column;
            justify-content:center;
            position:relative;
        }

        .left::before{
            content:'';
            position:absolute;
            width:420px;
            height:420px;
            background:#2563eb;
            border-radius:50%;
            top:-120px;
            left:-120px;
            opacity:.18;
            filter:blur(20px);
        }

        .system-badge{
            width:max-content;
            padding:8px 14px;
            border-radius:999px;
            background:rgba(255,255,255,0.08);
            border:1px solid rgba(255,255,255,0.1);
            font-size:13px;
            margin-bottom:25px;
            position:relative;
        }

        .title{
            font-size:54px;
            font-weight:800;
            line-height:1.1;
            margin-bottom:20px;
            position:relative;
        }

        .desc{
            color:#cbd5e1;
            font-size:16px;
            line-height:1.8;
            width:85%;
            position:relative;
        }

        .bottom-info{
            margin-top:50px;
            display:flex;
            gap:40px;
            position:relative;
        }

        .info-box h2{
            font-size:28px;
            margin-bottom:5px;
        }

        .info-box p{
            color:#94a3b8;
            font-size:14px;
        }

        .right{
            width:420px;
            background:white;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:40px;
        }

        .login-box{
            width:100%;
        }

        .login-title{
            font-size:36px;
            font-weight:800;
            margin-bottom:10px;
            color:#111827;
        }

        .login-subtitle{
            color:#6b7280;
            margin-bottom:35px;
            font-size:15px;
        }

        .input-group{
            margin-bottom:18px;
        }

        .input-label{
            display:block;
            margin-bottom:8px;
            color:#374151;
            font-size:14px;
            font-weight:600;
        }

        .input{
            width:100%;
            height:52px;
            border-radius:14px;
            border:1px solid #d1d5db;
            padding:0 16px;
            font-size:15px;
            transition:.2s;
        }

        .input:focus{
            outline:none;
            border-color:#2563eb;
            box-shadow:0 0 0 4px rgba(37,99,235,0.12);
        }

        .login-btn{
            width:100%;
            height:54px;
            border:none;
            border-radius:14px;
            background:#2563eb;
            color:white;
            font-size:15px;
            font-weight:700;
            cursor:pointer;
            transition:.2s;
            margin-top:10px;
        }

        .login-btn:hover{
            background:#1d4ed8;
            transform:translateY(-1px);
        }

        .error{
            background:#fee2e2;
            color:#b91c1c;
            padding:14px;
            border-radius:12px;
            margin-bottom:20px;
            font-size:14px;
        }

        .footer{
            margin-top:25px;
            text-align:center;
            font-size:13px;
            color:#9ca3af;
        }

        @media(max-width:900px){

            .container{
                width:95%;
                height:auto;
                flex-direction:column;
            }

            .left{
                padding:40px;
            }

            .title{
                font-size:38px;
            }

            .desc{
                width:100%;
            }

            .right{
                width:100%;
            }
        }
        .password-wrapper{
            position:relative;
        }

        .password-wrapper .input{
            padding-right:50px;
        }

        .toggle-password{
            position:absolute;
            right:16px;
            top:50%;
            transform:translateY(-50%);
            cursor:pointer;
            font-size:18px;
            color:#6b7280;
            user-select:none;
        }

    </style>
</head>
<body>

<div class="container">

    <div class="left">

        <div class="system-badge">
            Internal Management System
        </div>

        <div class="title">
            SUBCONT<br>
            SYSTEM
        </div>

        <div class="desc">
            Sistem management produksi, validasi NUP,
            monitoring operator, dan payroll subcont
            berbasis website realtime.
        </div>

        <div class="bottom-info">

            <div class="info-box">
                <h2>Realtime</h2>
                <p>Production Monitoring</p>
            </div>

            <div class="info-box">
                <h2>Secure</h2>
                <p>Internal Access System</p>
            </div>

        </div>

    </div>

    <div class="right">

        <div class="login-box">

            <div class="login-title">
                Login
            </div>

            <div class="login-subtitle">
                Masuk menggunakan akun subcont.
            </div>

            @if(session('error'))
                <div class="error">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="input-group">
                <label class="input-label">Username</label>

                <input
                    type="text"
                    name="username"
                    class="input"
                    placeholder="Masukkan username"
                    required
                    autofocus>
            </div>

            <div class="input-group">
                <label class="input-label">Password</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="input"
                        placeholder="Masukkan password"
                        required>

                    <span class="toggle-password" onclick="togglePassword()">
                        👁
                    </span>
                </div>
            </div>

            <button type="submit" class="login-btn">
                Masuk ke Sistem
            </button>
        </form>

            <div class="footer">
                Subcont System © 2026
            </div>

        </div>

    </div>

</div>

<script>

function togglePassword() {

    const passwordInput = document.getElementById('password');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
    } else {
        passwordInput.type = 'password';
    }

}

</script>

</body>
</html>