<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Profil</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .profile-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            border-bottom: 3px solid #4CAF50;
            padding-bottom: 10px;
        }
        .info-row {
            margin: 15px 0;
            padding: 10px;
            background: #f9f9f9;
            border-left: 4px solid #4CAF50;
        }
        .label {
            font-weight: bold;
            color: #555;
        }
        .value {
            color: #333;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="profile-card">
        <h1>📋 Detail Profil Mahasiswa</h1>
        
        <div class="info-row">
            <span class="label">Nama:</span>
            <span class="value">{{ $nama }}</span>
        </div>
        
        <div class="info-row">
            <span class="label">NIM:</span>
            <span class="value">{{ $nim }}</span>
        </div>
        
        <div class="info-row">
            <span class="label">Jurusan:</span>
            <span class="value">{{ $jurusan }}</span>
        </div>
        
        <div class="info-row">
            <span class="label">Email:</span>
            <span class="value">{{ $email }}</span>
        </div>
        
        <div style="margin-top: 30px;">
            <a href="{{ url('/') }}" style="color: #4CAF50; text-decoration: none;">← Kembali ke Home</a>
        </div>
    </div>
</body>
</html>