@extends('layouts.user')

@section('content')
<!-- Banner -->
<section class="relative bg-cover bg-center bg-no-repeat bg-fixed h-screen text-white flex items-center justify-center text-center px-4" style="background-image: url('https://www.djkn.kemenkeu.go.id/files/images/2021/01/SELAMATDATANGBREBES_OK.jpg');">
    <div class="absolute inset-0 bg-black bg-opacity-60"></div>
    <div class="container mx-auto relative z-10">
        <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight">Kabupaten Brebes</h1>
        <p class="mt-6 text-lg md:text-xl max-w-3xl mx-auto leading-relaxed">
            Sistem Informasi Geografis ini memetakan tingkat partisipasi pemilu di Kabupaten Brebes, menampilkan data persebaran partisipasi berdasarkan laporan resmi.
        </p>
    </div>
</section>

<!-- Pemetaan -->
<section id="map" class="py-16 px-4 bg-gray-50">
    <div class="container mx-auto text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6">Pemetaan Partisipasi Pemilu</h2>
        <div id="mapCluster" class="h-[600px] mt-8 rounded-xl shadow-lg"></div>
    </div>
</section>

<!-- Tentang Pemilu -->
<section id="tentang-pemilu" class="py-16 px-4 bg-white">
    <div class="container mx-auto flex flex-col md:flex-row items-center gap-8">
        <div class="md:w-1/3 w-full flex justify-center">
            <img src="{{ asset('images/pemilu.jpg') }}" alt="Gambar Partisipasi Pemilu" class="rounded-xl shadow-lg max-w-full h-auto">
        </div>
        <div class="md:w-2/3 w-full md:pl-10 mt-6 md:mt-0">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800">Apa Itu Partisipasi Pemilu?</h2>
            <p class="mt-4 text-gray-600 leading-relaxed">
                Partisipasi pemilu mencerminkan tingkat keterlibatan masyarakat dalam pemilihan umum, seperti kehadiran di Tempat Pemungutan Suara (TPS). Tingkat partisipasi dihitung berdasarkan perbandingan jumlah pemilih yang hadir dengan jumlah pemilih terdaftar di suatu wilayah.
            </p>
        </div>
    </div>
</section>

<!-- Cara Meningkatkan Partisipasi -->
<section class="py-16 bg-gray-100 text-center">
    <div class="container mx-auto">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6">Cara Meningkatkan Partisipasi Pemilu</h2>
        <p class="mt-4 text-gray-600 max-w-2xl mx-auto">Langkah-langkah strategis untuk mendorong partisipasi masyarakat dalam pemilu.</p>
        <div class="flex flex-wrap justify-center mt-8 gap-6">
            <div class="w-full md:w-1/3 p-4">
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                    <img src="https://cdn-icons-png.flaticon.com/512/854/854878.png" alt="Edukasi Pemilih" class="w-16 mx-auto mb-4">
                    <h3 class="text-xl font-semibold text-red-600">Edukasi Pemilih</h3>
                    <p class="text-gray-600 mt-2">Berikan informasi tentang pentingnya pemilu dan tata cara memilih yang benar.</p>
                </div>
            </div>
            <div class="w-full md:w-1/3 p-4">
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135768.png" alt="Akses TPS" class="w-16 mx-auto mb-4">
                    <h3 class="text-xl font-semibold text-red-600">Permudah Akses ke TPS</h3>
                    <p class="text-gray-600 mt-2">Pastikan TPS mudah dijangkau dan tersedia di setiap wilayah.</p>
                </div>
            </div>
            <div class="w-full md:w-1/3 p-4">
                <div class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition duration-300">
                    <img src="https://cdn-icons-png.flaticon.com/512/929/929426.png" alt="Kampanye Sosial" class="w-16 mx-auto mb-4">
                    <h3 class="text-xl font-semibold text-red-600">Kampanye Sosial</h3>
                    <p class="text-gray-600 mt-2">Manfaatkan media sosial untuk meningkatkan kesadaran tentang pemilu.</p>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    var mapCluster = L.map('mapCluster').setView([-6.9848164, 109.0898518], 10);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap contributors'
    }).addTo(mapCluster);

    Promise.all([
        fetch("{{ asset('storage/geojson/kabupaten.geojson') }}").then(res => res.json()),
        fetch("{{ route('pemilu_clustering.map.user') }}").then(res => res.json())
    ]).then(([geojson, clusteringResponse]) => {
        const clusteringData = clusteringResponse.data ?? clusteringResponse;
        const clusterColors = {
            'Tinggi': '#D62324', // KPU Red
            'Sedang': '#003087', // KPU Blue
            'Rendah': '#4A4A4A'  // KPU Gray
        };

        function getColor(cluster) {
            return clusterColors[cluster] || '#95a5a6';
        }

        function onEachFeature(feature, layer) {
            const kecamatan = feature.properties.district || feature.properties.Kecamatan || feature.properties.kecamatan || feature.properties.nama || '';
            const data = clusteringData.find(d => d.kecamatan && kecamatan && d.kecamatan.toLowerCase() === kecamatan.toLowerCase());

            let content = `<div class="p-4 bg-white rounded-lg shadow"><strong class="text-red-600">${kecamatan}</strong><br>`;
            if (data) {
                content += `Klaster: <strong>${data.nama_klaster}</strong><br>`;
                content += `Jumlah Desa: ${data.jumlah_desa}<br>`;
                content += `Total TPS: ${data.total_tps}<br>`;
                content += `Total Partisipasi: ${data.total_partisipasi}</div>`;
            } else {
                content += 'Tidak ada data klaster</div>';
            }

            layer.bindPopup(content);
            layer.setStyle({
                fillColor: data ? getColor(data.nama_klaster) : '#ccc',
                fillOpacity: 0.7,
                color: '#333',
                weight: 1
            });
        }

        L.geoJSON(geojson, {
            onEachFeature: onEachFeature
        }).addTo(mapCluster);
    }).catch(err => {
        console.error('Error loading map data:', err);
    });
</script>
@endpush
@endsection