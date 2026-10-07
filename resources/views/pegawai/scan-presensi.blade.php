<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Memproses Presensi</title>
</head>
<body>

    <p id="status">Memproses presensi...</p>

    <script>
        navigator.geolocation.getCurrentPosition(
            function(position) {

                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;

                fetch("{{ route('qr.process', $qr->token) }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document
                            .querySelector('meta[name="csrf-token"]')
                            .getAttribute('content')
                    },
                    body: JSON.stringify({
                        latitude: latitude,
                        longitude: longitude
                    })
                })
                .then(response => response.json())
                .then(data => {

                    if (data.success) {
                        document.getElementById('status').innerText =
                            'Presensi Berhasil';
                    } else {
                        document.getElementById('status').innerText =
                            data.message;
                    }

                })
                .catch(error => {
                    document.getElementById('status').innerText =
                        'Terjadi kesalahan saat memproses presensi.';
                });
            },

            function(error) {
                document.getElementById('status').innerText =
                    'Izin lokasi diperlukan untuk melakukan presensi.';
            }
        );
    </script>

</body>
</html>