<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard KertasKu</title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 860px; margin: auto; padding: 24px; background: #f5f8fb; color: #172b3a; }
        dl { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 16px; }
        dl div { background: #fff; border-top: 4px solid #1f6f8b; padding: 16px; }
        dd { margin: 8px 0 0; font-size: 1.5rem; font-weight: 700; }
        section { background: #fff; padding: 16px; }
    </style>
</head>
<body>
    <h1>Dashboard KertasKu</h1>
    <p>Angka di halaman ini masih data contoh.</p>

    <dl>
        @foreach ($statistik as $label => $nilai)
            <div><dt>{{ $label }}</dt><dd>{{ $nilai }}</dd></div>
        @endforeach
    </dl>

    <section>
        <h2>Berat kertas per bulan (kg)</h2>
        <canvas id="grafik"></canvas>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        new Chart(document.getElementById('grafik'), {
            type: 'bar',
            data: {
                labels: @json($bulan),
                datasets: [{ label: 'Berat (kg)', data: @json($berat), backgroundColor: '#1f6f8b' }]
            }
        });
    </script>
</body>
</html>
