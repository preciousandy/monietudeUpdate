<div class="w-full min-w-0 max-w-full overflow-hidden flex flex-col justify-between">
  <div class="flex items-center justify-between mb-3">
    <h3 class="text-xs sm:text-sm font-bold text-slate-800 flex items-center gap-2">
      <span class="w-2.5 h-2.5 rounded-full bg-blue-500 shrink-0"></span>
      <span>{{ $title }}</span>
    </h3>
  </div>

  <div class="relative w-full h-56 sm:h-64 lg:h-72 max-w-full overflow-hidden">
    <canvas id="{{$id}}"></canvas>
  </div>
</div>

@push('scripts')

<script type="module">
  const chartElement = document.getElementById('{{$id}}');
  if (chartElement) {
    const labels = @json($chartLabels);
    const data = @json($chartData);

    const myChart = new Chart(chartElement, {
      type: "line",
      data: {
        labels: labels,
        datasets: [
          {
            label: '{{$title}}',
            data: data,
            fill: true,
            tension: 0.4,
            backgroundColor: "rgba(54, 162, 235, 0.15)",
            borderColor: "rgba(54, 162, 235, 1)",
            borderWidth: 2,
            pointRadius: 2,
            pointHoverRadius: 4,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: {
          duration: 750,
          easing: "easeInOutQuart",
        },
        scales: {
          x: {
            ticks: {
              display: false,
            },
            grid: {
              display: false,
            }
          },
          y: {
            beginAtZero: true,
            ticks: {
              font: {
                size: 10
              }
            }
          },
        },
        plugins: {
          legend: {
            display: false,
          },
          tooltip: {
            enabled: true,
            padding: 8,
            cornerRadius: 8,
          }
        },
        elements: {
          line: {
            tension: 0.4,
          },
        },
      },
    });
  }
</script>

@endpush