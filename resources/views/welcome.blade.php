@vite('resources/css/app.css')

<div class="p-4">

    <button id="btnCekOngkir" class="px-4 py-2 bg-green-600 text-white rounded-lg">
        Cek Ongkir
    </button>

    <div id="hasil" class="mt-4 text-lg font-semibold"></div>
</div>

<script>
    document.getElementById('btnCekOngkir').addEventListener('click', function() {

        if (!navigator.geolocation) {
            alert("Browser kamu tidak mendukung geolocation.");
            return;
        }

        navigator.geolocation.getCurrentPosition(async function(pos) {

                const lat = pos.coords.latitude;
                const lng = pos.coords.longitude;

                const response = await fetch("{{ route('cekOngkir') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        lat,
                        lng
                    })
                });

                const data = await response.json();

                document.getElementById('hasil').innerHTML =
                    `Jarak: <b>${data.jarak_km} km</b><br>
             Ongkir: <b>Rp ${data.ongkir.toLocaleString()}</b>`;

            },
            function(error) {
                alert("Tidak bisa mengambil lokasi: " + error.message);
            });
    });
</script>
