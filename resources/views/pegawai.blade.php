<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pegawai Lucu ✨</title>

    <!-- Impor font yang lucu dan bulat dari Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-pastel: #f3dae2;
            --card-bg: #ffffff;
            --text-color: #5c5470;
            --header-color: #ff85a2;
            --info-bg: #fde2e4;
            --info-border: #ffc2d1;
            --button-bg: #ff85a2;
            --button-hover: #ff6b8d;
            --shadow: rgba(159, 133, 149, 0.15);
        }

        body {
            font-family: 'Nunito', sans-serif;
            line-height: 1.6;
            background-color: var(--bg-pastel);
            color: var(--text-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }


        .card-container {
            max-width: 600px;
            width: 100%;
            background-color: var(--card-bg);
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 30px var(--shadow);
            border: 2px solid white;
            transition: transform 0.3s ease;
        }

        .card-container:hover {
            transform: translateY(-5px);
        }

        h1 {
            text-align: center;
            color: var(--header-color);
            margin-bottom: 30px;
            font-size: 2em;
            font-weight: 700;
        }

        .data-row {
            display: flex;
            margin-bottom: 12px;
            font-size: 1.1em;
        }

        .data-row strong {
            display: inline-block;
            width: 200px;
            flex-shrink: 0;
            font-weight: 600;
        }

        .info-box {
            background-color: var(--info-bg);
            border-left: 5px solid var(--info-border);
            padding: 15px 20px;
            border-radius: 10px;
            margin: 30px 0;
            text-align: center;
            font-style: italic;
            color: var(--header-color);
            font-weight: 600;
        }

        .skills-list {
            padding-left: 20px;
            margin: 0;
            list-style-type: '🌸 ';
        }
        .skills-list li {
            padding-left: 10px;
            margin-bottom: 5px;
        }


        .button-container {
            text-align: center;
            margin-top: 30px;
        }

        .pretty-button {
            display: inline-block;
            background: var(--button-bg);
            color: white;
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.1em;
            box-shadow: 0 4px 15px var(--shadow);
            transition: all 0.3s ease;
        }

        .pretty-button:hover {
            background: var(--button-hover);
            transform: scale(1.05);
        }

    </style>
</head>
<body>

    <div class="card-container">
        <h1>  Profil Pegawai ☕︎ </h1>

        <div class="data-row">
            <strong>Nama Lengkap:</strong>
            <span>{{ $pegawai['employee_name'] }}</span>
        </div>
        <div class="data-row">
            <strong>Usia Saat Ini:</strong>
            <span>{{ $pegawai['age'] }} tahun</span>
        </div>
        <div class="data-row">
            <strong>Jabatan:</strong>
            <span>{{ $pegawai['position'] }}</span>
        </div>
        <div class="data-row">
            <strong>Tanggal Bergabung:</strong>
            <span>{{ \Carbon\Carbon::parse($pegawai['join_date'])->format('d F Y') }}</span>
        </div>
        <div class="data-row">
            <strong>Masa Kerja:</strong>
            <span>{{ $pegawai['working_duration'] }} hari</span>
        </div>
        <div class="data-row">
            <strong>Gaji Bulanan:</strong>
            <span>{{ $pegawai['salary'] }}</span>
        </div>
        <div class="data-row">
            <strong>Cita-cita Karir:</strong>
            <span>{{ $pegawai['career_goal'] }}</span>
        </div>
        <div class="data-row">
            <strong>Keahlian Utama:</strong>
            <ul class="skills-list">
                @foreach($pegawai['skills'] as $skill)
                    <li>{{ $skill }}</li>
                @endforeach
            </ul>
        </div>

        <div class="info-box">
            {{ $pegawai['information'] }}
        </div>

        <div class="button-container">
            <a href="#" class="pretty-button">Hubungi Pegawai</a>
        </div>
    </div>

</body>
</html>
