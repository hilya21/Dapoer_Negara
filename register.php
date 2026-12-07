<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Dapoer Negara</title>
    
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

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: var(--font-main); }

        body {
            background-color: #DED6C7; 
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 40px 20px;
        }

        .wrapper {
            width: 480px;
            background: var(--bg-cream); 
            border-radius: 15px; 
            overflow: hidden;
            box-shadow: 0 30px 60px rgba(0,0,0,0.1);
            animation: fadeIn 0.8s ease;
            display: flex;
            flex-direction: column;
        }

        
        .info-banner {
            background: var(--button-black);
            color: #fff;
            padding: 35px 25px;
            text-align: center;
        }

        .info-banner h2 {
            font-family: var(--font-title);
            font-size: 22px;
            letter-spacing: 4px;
            text-transform: uppercase;
        }

        .form-box { 
            padding: 35px 45px; 
            max-height: 520px; 
            overflow-y: auto;
        }

        
        .form-box::-webkit-scrollbar { width: 5px; }
        .form-box::-webkit-scrollbar-thumb { background: #dcdcdc; border-radius: 10px; }

        .input-box {
            position: relative;
            margin-bottom: 20px;
        }

        
        .input-box label { 
            display: block; 
            font-size: 11px; 
            color: var(--text-dark); 
            font-weight: 700; 
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 8px; 
        }

        
        .input-box input {
            width: 100%; 
            border: 1px solid var(--border-color); 
            border-radius: 5px;
            outline: none; 
            padding: 12px 15px; 
            font-size: 14px; 
            background: var(--input-white); 
            color: var(--text-dark);
            font-weight: 500;
        }

        .input-box input:focus {
            border-color: #000;
        }

       
        .tombol_login {
            width: 100%; 
            padding: 16px;
            background: var(--button-black);
            border: none; 
            border-radius: 5px; 
            color: #fff;
            font-size: 13px; 
            font-weight: 600; 
            text-transform: uppercase;
            letter-spacing: 2px;
            cursor: pointer; 
            margin-top: 10px;
            transition: 0.3s;
        }

        .tombol_login:hover { 
            background: #333; 
            transform: translateY(-1px);
        }

        .back-link { 
            display: block; 
            text-align: center; 
            margin-top: 25px; 
            font-size: 11px; 
            color: #666; 
            text-decoration: none; 
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .back-link:hover {
            color: var(--button-black);
            text-decoration: underline;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <div class="wrapper">
        <div class="info-banner">
            <h2>REGISTRASI AKUN</h2>
        </div>

        <div class="form-box">
            <form action="cekregister.php" method="POST">
                
                <div class="input-box">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" placeholder="Nama Lengkap" required>
                </div>

                <div class="input-box">
                    <label>NIM</label>
                    <input type="text" name="nim" placeholder="Masukkan NIM Anda" required>
                </div>

                <div class="input-box">
                    <label>Alamat</label>
                    <input type="text" name="alamat" placeholder="Alamat lengkap" required>
                </div>

                <div class="input-box">
                    <label>No Telepon</label>
                    <input type="text" name="telepon" placeholder="0812xxxx" required>
                </div>

                <div class="input-box">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Buat username" required>
                </div>

                <div class="input-box">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="********" required>
                </div>

                <div class="input-box">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="email@contoh.com" required>
                </div>

                <input type="submit" class="tombol_login" value="Daftar Sekarang">
                
                <a href="index.php" class="back-link">← Kembali ke Login</a>
            </form>
        </div>
    </div>

</body>
</html>