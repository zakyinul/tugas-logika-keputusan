<?php
$hasil1 = $hasil2 = $hasil3 = $hasil4 = $hasil5 = $hasil6 = $hasil7 = "";

if (isset($_POST['aksi'])) {

    // 1. Kupon
    if ($_POST['aksi'] == "kupon") {
        $kode = $_POST['kupon'] ?? "";
        if ($kode == "BACA") {
            $hasil1 = "✅ Akses premium gratis selama 1 hari";
        } else {
            $hasil1 = "❌ Kode kupon tidak valid";
        }
    }

    // 2. Status buku
    elseif ($_POST['aksi'] == "buku") {
        $status = $_POST['status_buku'] ?? "";
        if ($status == "tidak tersedia") {
            $hasil2 = "📚 Buku sedang dipinjam";
        } else {
            $hasil2 = "✅ Buku tersedia";
        }
    }

    // 3. Poin
    elseif ($_POST['aksi'] == "poin") {
        $poin = $_POST['poin'] ?? 0;
        if ($poin > 500) {
            $hasil3 = "🎁 Bisa ditukar dengan e-book";
        } else {
            $hasil3 = "❌ Kurang " . (500 - $poin) . " poin lagi";
        }
    }

    // 4. Status akun
    elseif ($_POST['aksi'] == "akun") {
        $status = $_POST['status_akun'] ?? "";

        if ($status == "gold") {
            $hasil4 = "👑 Premium Gold: Diskon 50%";
        } elseif ($status == "silver") {
            $hasil4 = "🥈 Premium Silver: Diskon 20%";
        } elseif ($status == "umum") {
            $hasil4 = "🙂 Akses terbatas";
        } elseif ($status == "trial") {
            $hasil4 = "⏳ Hanya 3 buku pertama";
        } elseif ($status == "telat") {
            $hasil4 = "⚠️ Akun dikunci";
        } elseif ($status == "nonaktif") {
            $hasil4 = "❌ Akun dihapus";
        } else {
            $hasil4 = "❓ Tidak dikenali";
        }
    }

    // 5. Nested
    elseif ($_POST['aksi'] == "nested") {
        $lulus = $_POST['lulus'] ?? "";
        $kota = $_POST['kota'] ?? "";

        if ($lulus == "ya") {
            if ($kota == "luar") {
                $hasil5 = "🏠 Uang saku + tempat tinggal";
            } elseif ($kota == "dalam") {
                $hasil5 = "💰 Hanya uang saku";
            } else {
                $hasil5 = "❌ Kota tidak valid";
            }
        } elseif ($lulus == "tidak") {
            $hasil5 = "😢 Coba lagi nanti";
        } else {
            $hasil5 = "❓ Tidak dikenali";
        }
    }

    // 6. AND
    elseif ($_POST['aksi'] == "and") {
        $login = $_POST['login'] ?? "";
        $email = $_POST['email'] ?? "";

        if ($login == "ya" && $email == "ya") {
            $hasil6 = "⬇️ Boleh download";
        } else {
            $hasil6 = "❌ Ditolak";
        }
    }

    // 7. OR
    elseif ($_POST['aksi'] == "or") {
        $profesi = $_POST['profesi'] ?? "";
        $kartu = $_POST['kartu'] ?? "";

        if ($profesi == "pelajar" || $kartu == "ya") {
            $hasil7 = "💸 Dapat diskon";
        } else {
            $hasil7 = "❌ Tidak dapat diskon";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>logika keputusan</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            text-align: center;
        }

        .card {
            background: white;
            color: black;
            padding: 20px;
            margin: 15px auto;
            width: 320px;
            border-radius: 10px;
        }

        input, select, button {
            margin: 5px;
            padding: 8px;
            width: 80%;
        }

        button {
            background: #667eea;
            color: white;
            border: none;
        }

        .hasil {
            margin-top: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h1>💻 Logika keputusan</h1>

<div class="card">
    <h3>1. Kupon</h3>
    <form method="POST">
        <input type="text" name="kupon">
        <button name="aksi" value="kupon">Cek</button>
    </form>
    <div class="hasil"><?php echo $hasil1; ?></div>
</div>

<div class="card">
    <h3>2. Status Buku</h3>
    <form method="POST">
        <select name="status_buku">
            <option value="tersedia">Tersedia</option>
            <option value="tidak tersedia">Tidak tersedia</option>
        </select>
        <button name="aksi" value="buku">Cek</button>
    </form>
    <div class="hasil"><?php echo $hasil2; ?></div>
</div>

<div class="card">
    <h3>3. Poin</h3>
    <form method="POST">
        <input type="number" name="poin">
        <button name="aksi" value="poin">Cek</button>
    </form>
    <div class="hasil"><?php echo $hasil3; ?></div>
</div>

<div class="card">
    <h3>4. Status Akun</h3>
    <form method="POST">
        <select name="status_akun">
            <option value="gold">Gold</option>
            <option value="silver">Silver</option>
            <option value="umum">umum</option>
            <option value="trial">Trial</option>
            <option value="telat">Telat</option>
            <option value="nonaktif">Non-Aktif</option>
        </select>
        <button name="aksi" value="akun">Cek</button>
    </form>
    <div class="hasil"><?php echo $hasil4; ?></div>
</div>`

<div class="card">
    <h3>5. Nested</h3>
    <form method="POST">
        <select name="lulus">
            <option value="ya">Lulus</option>
            <option value="tidak">Tidak</option>
        </select>
        <select name="kota">
            <option value="luar">Luar</option>
            <option value="dalam">Dalam</option>
        </select>
        <button name="aksi" value="nested">Cek</button>
    </form>
    <div class="hasil"><?php echo $hasil5; ?></div>
</div>

<div class="card">
    <h3>6. AND</h3>
    <form method="POST">
        <select name="login">
            <option value="ya">Ya</option>
            <option value="tidak">Tidak</option>
        </select>
        <select name="email">
            <option value="ya">Ya</option>
            <option value="tidak">Tidak</option>
        </select>
        <button name="aksi" value="and">Cek</button>
    </form>
    <div class="hasil"><?php echo $hasil6; ?></div>
</div>

<div class="card">
    <h3>7. OR</h3>
    <form method="POST">
        <input type="text" name="profesi">
        <select name="kartu">
            <option value="ya">Ya</option>
            <option value="tidak">Tidak</option>
        </select>
        <button name="aksi" value="or">Cek</button>
    </form>
    <div class="hasil"><?php echo $hasil7; ?></div>
</div>

</body>
</html>