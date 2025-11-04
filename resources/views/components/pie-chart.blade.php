<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard - Pie Chart Partisipasi Pemilu</title>
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div style="width: 400px; height: 500px; margin: auto;">
        <canvas id="pieChart"></canvas>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            fetch('/admin/pie-chart-data')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(data => {
                    if (!data || data.length === 0) {
                        console.warn('No data received from API');
                        return;
                    }

                    const ctx = document.getElementById('pieChart').getContext('2d');
                    new Chart(ctx, {
                        type: 'pie',
                        data: {
                            labels: data.map(item => item.nama_klaster),
                            datasets: [{
                                label: 'Jumlah Kecamatan',
                                data: data.map(item => item.total_kecamatan),
                                backgroundColor: [
                                    '#D62324', // KPU Red (Tinggi)
                                    '#003087', // KPU Blue (Sedang)
                                    '#4A4A4A', // KPU Gray (Rendah)
                                ],
                                borderColor: [
                                    '#D62324',
                                    '#003087',
                                    '#4A4A4A',
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'top'
                                },
                                title: {
                                    display: true,
                                    text: 'Jumlah Kecamatan Berdasarkan Klaster'
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            return `${context.label}: ${context.raw} kecamatan`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                })
                .catch(error => {
                    console.error('Error fetching data:', error);
                    document.getElementById('pieChart').insertAdjacentHTML('afterend',
                        '<div style="color: red; text-align: center; margin-top:10px;">Gagal memuat data. Silakan coba lagi.</div>'
                    );
                });
        });
    </script>
</body>

</html>