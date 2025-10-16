<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Kemahasiswaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            background: url('{{ asset("images/background-uin-malang.jpg") }}') no-repeat center center/cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            display: flex;
            width: 900px;
            height: 520px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        .left {
            width: 45%;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(6px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 30px;
        }
        .left img {
            width: 130px;
            margin-bottom: 20px;
        }
        .left h2 {
            color: #006837;
            font-weight: 600;
            text-align: center;
            font-size: 1.0rem;
        }
        .right {
            width: 55%;
            background: #ffffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            padding: 40px;
        }
        .right h2 {
            color: #006837;
            margin-bottom: 25px;
            font-weight: 600;
        }
        .input-group {
            width: 100%;
            margin-bottom: 15px;
        }
        .input-group input {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
        }
        button {
            width: 100%;
            padding: 10px;
            background: #006837;
            color: #fff;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background: #004f29;
        }
        p {
            margin-top: 15px;
            font-size: 0.9rem;
            color: #444;
        }
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                width: 95%;
                height: auto;
            }
            .left, .right {
                width: 100%;
                height: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="left">
            <img src="{{ asset('images/Logo UIN Malang.png') }}" alt="Logo UIN Malang">
            <h2>Sistem Informasi<br>Kemahasiswaan UIN Maulana<br>Malik Ibrahim Malang</h2>
        </div>
        <div class="right">
            <h2>Login Mahasiswa</h2>
            <form action="#" method="POST">
                @csrf
                <div class="input-group">
                    <input type="text" name="nim" placeholder="Masukkan NIM" required>
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder="Masukkan Password" required>
                </div>
                <button type="submit">Masuk</button>
            </form>
            <p>Belum punya akun? <a href="#">Daftar di sini</a></p>
        </div>
    </div>
</body>
</html>
