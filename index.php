<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Dapoer Negara</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Montserrat:wght@200;300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --bg-cream: #F5F0E6;     
            --input-white: #FFFFFF;    
            --text-dark: #333333;      
            --button-black: #1A1A1A;   
            --border-color: #D1D1D1;
            --font-main: 'Montserrat', sans-serif;
            --font-title: 'Playfair Display', serif;
        }

        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box; 
            font-family: var(--font-main); 
        }

        body {
            background-color: #DED6C7; 
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .wrapper {
            width: 850px;
            height: 500px;
            background: var(--bg-cream); 
            display: flex;
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            animation: fadeIn 1s ease;
        }

        .form-box {
            width: 50%;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .info-text {
            width: 50%;
            background: var(--button-black);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px;
            color: var(--bg-cream);
        }

        .info-text h2 {
            font-family: var(--font-title);
            font-size: 32px;
            letter-spacing: 2px;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .info-text p {
            font-size: 12px;
            letter-spacing: 1px;
            line-height: 2;
            opacity: 0.9;
        }

        h2.login-title {
            font-family: var(--font-title);
            font-size: 28px;
            color: var(--button-black);
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 4px;
            text-align: center;
        }

        .input-box {
            position: relative;
            width: 100%;
            margin-bottom: 25px;
        }

        .input-box input {
            width: 100%; 
            padding: 12px 15px;
            background: var(--input-white); 
            border: 1px solid var(--border-color); 
            border-radius: 5px;
            outline: none;
            font-size: 14px; 
            color: var(--text-dark);
        }

        .input-box label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-dark);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
        }

        .input-box label {
            position: static;
            pointer-events: auto;
        }

        .tombol_login {
            width: 100%; 
            height: 50px; 
            background: var(--button-black); 
            border: none; 
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px; 
            color: #fff; 
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: 0.3s;
            margin-top: 20px;
            font-weight: 600;
        }

        .tombol_login:hover { 
            background: #333; 
        }

        .link { 
            text-align: center; 
            margin-top: 25px; 
            font-size: 14px; 
        }

        .link p { color: #666; }

        .link a { 
            color: var(--button-black); 
            text-decoration: underline;
            font-weight: 700; 
        }

        @keyframes fadeIn {
            from { 
                opacity: 0; 
                transform: translateY(10px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="form-box">
            <h2 class="login-title">Sign In</h2>
            <form action="ceklogin.php" method="POST">
                <div class="input-box">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Masukkan Username" required>
                </div>
                <div class="input-box">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="******" required>
                </div>
                <button type="submit" class="tombol_login">Login</button>
                <div class="link">
                    <p>Belum Punya Akun? <a href="register.php">Register</a></p>
                </div>
            </form>
        </div>
        <div class="info-text">
            <h2>Selamat Datang!!!</h2>
            <p>Masuk untuk memesan hidangan<br>spesial dari Dapoer Negara.</p>
        </div>
    </div>
</body>
</html>