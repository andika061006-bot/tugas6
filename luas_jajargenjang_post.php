<!DOCTYPE html>
<html>
<head>
    <title>Hitung Luas Jajar Genjang (_POST)</title>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            /* background gradient RGB */
            background: linear-gradient(135deg, rgb(255, 99, 132), rgb(54, 162, 235), rgb(75, 192, 192));
            background-size: 300% 300%;
            animation: gradientMove 6s ease infinite;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .form-container {
            background: white;
            padding: 25px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            text-align: center;
        }

        .form-label {
            font-weight: bold;
            font-size: 16px;
            color: #2c3e50;
        }

        .form-label span {
            color: #27ae60;
            font-style: italic;
        }

        .input-box {
            padding: 8px;
            margin: 10px 0 20px;
            border-radius: 8px;
            border: 1px solid #ccc;
            width: 220px;
        }

        .btn-submit {
            padding: 10px 20px;
            background-color: #27ae60;
            border: none;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            transition: 0.3s;
        }

        .btn-submit:hover {
            background-color: #219150;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>🟩 Form Hitung Luas Jajar Genjang (_POST) 🟩</h2>
        <form method="POST" action="">
            <label class="form-label" for="alas">📏 Nilai <span>Alas</span> :</label><br>
            <input type="number" name="alas" id="alas" class="input-box" required><br>

            <label class="form-label" for="tinggi">📐 Nilai <span>Tinggi</span> :</label><br>
            <input type="number" name="tinggi" id="tinggi" class="input-box" required><br>

            <input type="submit" value="Hitung Luas" class="btn-submit">
        </form>
    </div>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['alas']) && isset($_POST['tinggi'])) {
        $alas = $_POST['alas'];
        $tinggi = $_POST['tinggi'];

        // Rumus luas jajar genjang
        $luas = $alas * $tinggi; // 2 perkalian: alas × tinggi

        // Popup aesthetic hijau + centang
        echo "<script>
                Swal.fire({
                    title: '✅ Perhitungan Selesai!',
                    html: '<b>📏 Alas:</b> $alas <br><b>📐 Tinggi:</b> $tinggi <br><hr><b>🟩 Luas Jajar Genjang = $luas</b>',
                    icon: 'success',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#28a745',
                    background: '#e9f9ee',
                });
              </script>";
    }
    ?>
</body>
</html>



