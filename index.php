<?php
// =======================
// Hitung Mundur Iteratif
// =======================
function countdownIteratif($n) {
    while ($n >= 0) {
        $n--;
    }
}

// =======================
// Hitung Mundur Rekursif
// =======================
function countdownRekursif($n) {
    if ($n < 0) return;
    countdownRekursif($n - 1);
}

$labels = [];
$timeIteratif = [];
$timeRekursif = [];

if (isset($_POST['max'])) {
    $max = (int)$_POST['max'];

    for ($i = 1; $i <= $max; $i *= 2) {
        $labels[] = $i;

        $start = microtime(true);
        countdownIteratif($i);
        $timeIteratif[] = microtime(true) - $start;

        $start = microtime(true);
        countdownRekursif($i);
        $timeRekursif[] = microtime(true) - $start;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Analisis Kompleksitas - Hitung Mundur</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="w-full max-w-4xl bg-white rounded-2xl shadow-lg p-8">

    <h1 class="text-3xl font-bold text-gray-800 text-center mb-2">
        Analisis Kompleksitas Algoritma
    </h1>
    <p class="text-center text-gray-600 mb-8">
        Studi Kasus: <span class="font-semibold">Hitung Mundur (Iteratif vs Rekursif)</span>
    </p>

    <!-- Form Input -->
    <form method="post" class="flex flex-col md:flex-row gap-4 justify-center mb-8">
        <input 
            type="number" 
            name="max" 
            placeholder="Masukkan nilai maksimum n"
            required
            class="border border-gray-300 rounded-lg px-4 py-2 w-full md:w-1/2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
        <button 
            type="submit"
            class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition"
        >
            Proses
        </button>
    </form>

    <div class="grid md:grid-cols-2 gap-6 mt-10 mb-10">

        <!-- Iteratif -->
        <div class="bg-gray-900 text-green-400 p-5 rounded-xl text-sm">
            <h3 class="text-white font-semibold mb-3">
                Algoritma Iteratif
            </h3>
            <pre>
            function countdownIteratif($n) {
                while ($n >= 0) {
                    $n--;
                }
            }
            </pre>
        </div>

        <!-- Rekursif -->
        <div class="bg-gray-900 text-blue-400 p-5 rounded-xl text-sm">
            <h3 class="text-white font-semibold mb-3">
                Algoritma Rekursif
            </h3>
            <pre>
            function countdownRekursif($n) {
                if ($n < 0) {
                    return;
                }
                countdownRekursif($n - 1);
            }
            </pre>
        </div>
    </div>


    <?php if (!empty($labels)): ?>
    <!-- Grafik -->
    <div class="bg-gray-50 p-6 rounded-xl shadow-inner">
        <canvas id="grafik"></canvas>
    </div>

    <script>
        const ctx = document.getElementById('grafik');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [
                    {
                        label: 'Iteratif (O(n))',
                        data: <?= json_encode($timeIteratif) ?>,
                        borderWidth: 3,
                        tension: 0.3
                    },
                    {
                        label: 'Rekursif (O(n))',
                        data: <?= json_encode($timeRekursif) ?>,
                        borderWidth: 3,
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    },
                    title: {
                        display: true,
                        text: 'Perbandingan Running Time'
                    }
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Ukuran Input (n)'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Waktu Eksekusi (detik)'
                        }
                    }
                }
            }
        });
    </script>
    <?php endif; ?>

    <!-- Footer
    <p class="text-center text-gray-400 text-sm mt-8">
        Tugas Besar Analisis Kompleksitas Algoritma • PHP & Tailwind CSS
    </p> -->

</div>

</body>
</html>
