<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil - APPOINT</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: "Inter", sans-serif;
            background: #f6f9f6;
            color: #202b25;
            min-height: 100vh;
        }

        .header {
            height: 72px;
            background: white;
            display: flex;
            align-items: center;
            padding: 0 32px;
            border-bottom: 1px solid #edf1ed;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand img {
            width: 40px;
            height: 40px;
            object-fit: contain;
        }

        .brand h2 {
            color: #15933b;
            font-size: 18px;
        }

        .brand span {
            display: block;
            color: #87918a;
            font-size: 10px;
            margin-top: 2px;
        }

        .container {
            max-width: 850px;
            margin: auto;
            padding: 42px 25px 60px;
        }

        .back {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #69756e;
            text-decoration: none;
            font-size: 12px;
            margin-bottom: 25px;
        }

        .back:hover {
            color: #15933b;
        }

        .title {
            margin-bottom: 22px;
        }

        .title h1 {
            font-size: 25px;
            margin-bottom: 6px;
        }

        .title p {
            color: #87918a;
            font-size: 13px;
        }

.title-row {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 22px;
}

.title {
    margin-bottom: 0;
}

.back {
    display: flex;
    align-items: center;
    justify-content: center;
    color: #69756e;
    text-decoration: none;
    font-size: 18px;
    flex-shrink: 0;
    margin-top: 2px;
}

.back:hover {
    color: #15933b;
}
@media (max-width: 400px) {
    .title-row {
        align-items: flex-start;
    }

    .title h1 {
        font-size: 20px;
    }

    .back {
        font-size: 11px;
        padding: 8px 10px;
    }
}

        .profile-card {
            background: white;
            border: 1px solid #edf1ed;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.035);
        }

        .profile-header {
            background: linear-gradient(
                115deg,
                #2d963d 0%,
                #78b82d 50%,
                #d9df08 100%
            );

            padding: 30px;
            color: white;
            display: flex;
            align-items: center;
            gap: 18px;
        }

.photo-wrapper {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}

.profile-photo {
    width: 62px;
    height: 62px;
    border-radius: 50%;
    background: rgba(255,255,255,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 25px;
    overflow: hidden;
}

.profile-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.photo-form {
    margin: 0;
}

        .upload-photo {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 12px;
            border-radius: 9px;
            background: rgba(255,255,255,0.18);
            color: white;
            font-size: 11px;
            cursor: pointer;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .upload-photo:hover {
            background: rgba(255,255,255,0.28);
        }

        .profile-header h2 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .profile-header span {
            font-size: 11px;
            opacity: 0.9;
        }

        .profile-info {
            padding: 25px 30px;
        }

        .info-item {
            padding: 17px 0;
            border-bottom: 1px solid #edf1ed;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #8a948d;
            font-size: 11px;
            margin-bottom: 6px;
        }

        .info-value {
            font-size: 13px;
            font-weight: 600;
        }

        .info-input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #dce5dc;
    border-radius: 8px;
    font-family: "Inter", sans-serif;
    font-size: 13px;
    color: #202b25;
    background: #fff;
    outline: none;
    transition: border-color 0.2s;
}

.info-input:focus {
    border-color: #15933b;
}

.btn-save {
    margin-top: 20px;
    padding: 11px 18px;
    background: #15933b;
    color: white;
    border: none;
    border-radius: 9px;
    font-family: "Inter", sans-serif;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.btn-save:hover {
    background: #107a30;
}

.alert-success {
    background: #e8f5e9;
    color: #237a34;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 13px;
}

.alert-error {
    background: #fdecec;
    color: #b42318;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 13px;
}

        @media (max-width: 600px) {
            .header {
                padding: 0 18px;
            }

            .container {
                padding: 30px 18px 45px;
            }

            .profile-header {
                padding: 25px 20px;
            }

            .profile-info {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<header class="header">

    <div class="brand">

        <img src="{{ asset('images/logo.png') }}" alt="Logo APPOINT">

        <div>
            <h2>APPOINT</h2>
            <span>Kejaksaan Tinggi Jawa Barat</span>
        </div>

    </div>

</header>


<main class="container">
<div class="title-row">
    <a href="{{ route('pegawai.dashboard') }}" class="back">
        <i class="fa-solid fa-arrow-left"></i>
    </a>

    <div class="title">
        <h1>Profil Saya</h1>
        <p>Informasi data akun dan identitas pegawai.</p>
    </div>
</div>

    <section class="profile-card">

        <div class="profile-header">

<div class="photo-wrapper">

    <div class="profile-photo">

        @if (auth()->user()->profile_photo)
            <img
                src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                alt="Foto Profil"
            >
        @else
            <i class="fa-regular fa-user"></i>
        @endif

    </div>

    <form
        action="{{ route('pegawai.profil.foto') }}"
        method="POST"
        enctype="multipart/form-data"
        class="photo-form"
    >
        @csrf

        <label for="profile_photo" class="upload-photo">
            <i class="fa-solid fa-camera"></i>
            Ubah Foto
        </label>

        <input
            type="file"
            id="profile_photo"
            name="profile_photo"
            accept="image/*"
            hidden
            onchange="this.form.submit()"
        >
    </form>

</div>

<div>
    <h2>{{ auth()->user()->name }}</h2>

                <span>Pegawai</span>
            </div>

        </div>


<div class="profile-info">

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('pegawai.profil.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="info-item">
            <label for="name" class="info-label">Nama Lengkap</label>
            <input
                type="text"
                id="name"
                name="name"
                class="info-input"
                value="{{ old('name', auth()->user()->name) }}"
                required
            >
        </div>

        <div class="info-item">
            <div class="info-label">NIP</div>
            <div class="info-value">
                {{ auth()->user()->nip ?? '-' }}
            </div>
        </div>

        <div class="info-item">
            <div class="info-label">NRP</div>
            <div class="info-value">
                {{ auth()->user()->nrp ?? '-' }}
            </div>
        </div>

        <div class="info-item">
            <div class="info-label">Bidang</div>
            <div class="info-value">
                {{ auth()->user()->bidang ?? '-' }}
            </div>
        </div>

        <div class="info-item">
            <label for="email" class="info-label">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                class="info-input"
                value="{{ old('email', auth()->user()->email) }}"
                required
            >
        </div>

        <button type="submit" class="btn-save">
            <i class="fa-solid fa-floppy-disk"></i>
            Simpan Perubahan
        </button>
    </form>
</div>

    </section>

</main>

</body>
</html>