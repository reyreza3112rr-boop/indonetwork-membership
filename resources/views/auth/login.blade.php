<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Indonetwork</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap">

    <style>
        *{box-sizing:border-box;font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Arial}
        body{
            margin:0;
            background:#eef2f6;
            height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
        }
        .box{
            width:380px;
            background:#fff;
            border-radius:10px;
            box-shadow:0 10px 25px rgba(0,0,0,.08);
            overflow:hidden;
        }
        .top{
            padding:20px 25px;
            border-bottom:1px solid #eee;
            text-align:center;
        }
        .top img{
            width:210px;
        }
        .content{
            padding:25px;
        }
        .content p{
            margin:0 0 18px;
            text-align:center;
            color:#555;
            font-size:14px;
        }
        .input{
            width:100%;
            padding:12px 14px;
            border:1px solid #dfe3e8;
            border-radius:8px;
            margin-bottom:12px;
            outline:none;
            font-size:14px;
        }
        .input:focus{
            border-color:#1e88ff;
        }
        .btn{
            width:100%;
            padding:12px;
            border:none;
            border-radius:8px;
            background:#1e88ff;
            color:#fff;
            font-weight:600;
            cursor:pointer;
            font-size:14px;
        }
        .btn:hover{
            background:#0f76ea;
        }
        .link{
            margin-top:15px;
            text-align:center;
            font-size:13px;
            color:#666;
        }
        .link a{
            color:#1e88ff;
            text-decoration:none;
            font-weight:600;
        }
    </style>
</head>

<body>

<div class="text-center mb-3">
    <img src="{{ asset('assets/img/logo-indonetwork.png') }}" alt="Logo Indonetwork" width="230">
</div>

    <div class="content">
        <p>Sign in to start your session</p>

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <input type="email" name="email" class="input" placeholder="Email" required autofocus>
            <input type="password" name="password" class="input" placeholder="Password" required>

            <button type="submit" class="btn">Sign In</button>
        </form>

        <div class="link">
            Don't have an account? <a href="{{ route('register') }}">Register</a>
        </div>
    </div>
</div>

</body>
</html>