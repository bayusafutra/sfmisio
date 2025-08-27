<?= $this->extend('layouts/main') ?>

<?= $this->section('sidenav') ?>
  <div class="sidenav-header">
    <i class="fas fa-times p-3 cursor-pointer text-dark opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
    <a class="navbar-brand px-4 py-3 m-0" target="_blank">
    <img src="../assets/img/wismilak-logo.jpg" class="navbar-brand-img" width="26" height="26" alt="main_logo">
    <span class="ms-1 text-sm text-dark">SFM</span>
    </a>
  </div>
  <hr class="horizontal dark mt-0 mb-2">
  <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link active bg-gradient-dark text-white d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#dashboardMenu" role="button" aria-expanded="false" aria-controls="dashboardMenu">
            <i class="material-symbols-rounded opacity-5">dashboard</i>
            <span class="nav-link-text ms-1">Dashboard</span>
        </a>
        <div class="collapse" id="dashboardMenu">
          <ul class="nav flex-column ms-4">
            <li class="nav-item">
              <a class="nav-link text-dark" href="<?= route_to('index_dashboard') ?>">
                Overview
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-dark d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#dashboardSubMenu" role="button" aria-expanded="false" aria-controls="dashboardSubMenu">
                Report HJE
              </a>
              <div class="collapse" id="dashboardSubMenu">
                <ul class="nav flex-column ms-4">
                  <li class="nav-item">
                    <a class="nav-link text-dark" href="<?= route_to('dashboard_hje') ?>">Retail</a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link text-dark" href="<?= route_to('dashboard_hje_grosir') ?>">Grosir</a>
                  </li>
                </ul>
              </div>
            </li>
          </ul>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link text-dark" href="<?= route_to('index_hje') ?>">
        <i class="material-symbols-rounded opacity-5">table_view</i>
        <span class="nav-link-text ms-1">Survey HJE</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-dark" href="<?= route_to('list_brand') ?>">
        <i class="material-symbols-rounded opacity-5">receipt_long</i>
        <span class="nav-link-text ms-1">List Brand</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-dark" href="<?= route_to('list_outlet') ?>">
        <i class="material-symbols-rounded opacity-5">view_in_ar</i>
        <span class="nav-link-text ms-1">List Outlet</span>
        </a>
      </li>
      <li class="nav-item mt-3">
        <h6 class="ps-4 ms-2 text-uppercase text-xs text-dark font-weight-bolder opacity-5">Account pages</h6>
      </li>
      <li class="nav-item">
        <a class="nav-link text-dark" href="../pages/profile.html">
        <i class="material-symbols-rounded opacity-5">person</i>
        <span class="nav-link-text ms-1">Profile</span>
        </a>
      </li>
    </ul>
  </div>
  <div class="sidenav-footer position-absolute w-100 bottom-0 ">
    <div class="mx-3">
      <a class="btn btn-outline-dark mt-4 w-100" href="<?= base_url('logout') ?>" type="button">Log Out</a>
    </div>
  </div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
  <form method="GET" action="" id="filter-form">
    <div class="row mb-xl-2 mt-2">
      <div class="col-12">
        <div class="card h-100">
          <div class="card-header p-3">
            <p class="text-bold mb-0 text-capitalize">Filter by:</p>
            <div class="row g-2">
              <div class="col-md-5 col-12">
                <select name="filter_kategori" id="filter_kategori" class="form-select select2-no-search" style="width: 100%;">
                  <option value="">-- Kategori --</option>
                  <option value="All" <?= ($filter_kategori == "All") ? 'selected' : '' ?>>All</option>
                  <?php foreach ($list_kategori as $kategori): ?>
                    <option value="<?= $kategori['jenis_produk'] ?>" <?= ($kategori['jenis_produk'] == $filter_kategori) ? 'selected' : '' ?>>
                      <?= $kategori['jenis_produk'] ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-5 col-12">
                <select name="filter_brand" id="filter_brand" class="form-select select2" style="width: 100%;">
                  <option value="">-- Brand --</option>
                  <option value="All" <?= ($filter_brand == "All") ? 'selected' : '' ?>>All</option>
                  <?php foreach ($list_brand as $brand): ?>
                    <option value="<?= $brand['brand'] ?>" <?= ($brand['brand'] == $filter_brand) ? 'selected' : '' ?>>
                      <?= $brand['brand'] ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-md-2 col-12">
                <button type="submit" class="btn btn-success w-100" style="height: 40px;">OK</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <?php
      $hasBrand = !empty($filter_brand) && $filter_brand !== 'All';
      $hasKategori = !empty($filter_kategori) && $filter_kategori !== 'All';
      $hje_selector = $hje_selector ?? 'nasional';
      $filter_regional = $filter_regional ?? 'All';
    ?>

    <div class="row">
      <?php if ($hasBrand): ?>
        <div class="col-md-6 d-flex flex-column">
          <div class="row">
            <div class="col-md-6 mb-3">
              <div class="card h-100">
                <div class="card-header p-2 ps-3">
                  <div class="d-flex justify-content-between">
                    <div>
                      <p class="text-sm mb-0 text-capitalize">Total N Outlet</p>
                      <h4 class="mb-0"><?= esc($total_outlet) ?></h4>
                    </div>
                    <div class="icon icon-md icon-shape bg-gradient-dark shadow-dark shadow text-center border-radius-lg">
                      <i class="material-symbols-rounded opacity-10">weekend</i>
                    </div>
                  </div>
                </div>
                <hr class="dark horizontal my-0">
                <div class="card-footer p-2 ps-3">
                  <p class="mb-0 text-sm"><span class="text-success font-weight-bolder">(value)</span> (keterangan)</p>
                </div>
              </div>
            </div>

            <div class="col-md-6 mb-3">
              <div class="card h-100">
                <div class="card-header p-2 ps-3">
                  <div class="d-flex justify-content-between">
                    <div>
                      <p class="text-sm mb-0 text-capitalize">Total Brand</p>
                      <h4 class="mb-0"><?= esc($total_brand) ?></h4>
                    </div>
                    <div class="icon icon-md icon-shape bg-gradient-dark shadow-dark shadow text-center border-radius-lg">
                      <i class="material-symbols-rounded opacity-10">person</i>
                    </div>
                  </div>
                </div>
                <hr class="dark horizontal my-0">
                <div class="card-footer p-2 ps-3">
                  <p class="mb-0 text-sm"><span class="text-success font-weight-bolder">(value)</span> (keterangan)</p>
                </div>
              </div>
            </div>
          </div>

          <?php if ($hje_selector === 'nasional'): ?>
            <div id="chartRegional" class="chart-section">
              <div class="mb-3">
                <div class="card">
                  <div class="card-body">
                    <h6 class="mb-0">HJE by Regional</h6>
                    <p class="text-sm">(<span class="font-weight-bolder">All Regional</span>) Harga terbanyak</p>
                    <div class="chart">
                      <canvas id="chart-bars" class="chart-canvas" height="467"></canvas>
                    </div>
                    <hr class="dark horizontal">
                    <div class="d-flex">
                      <i class="material-symbols-rounded text-sm my-auto me-1">schedule</i>
                      <p class="mb-0 text-sm">(last updated)</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          <?php elseif ($hje_selector === 'regional'): ?>
            <div id="chartArea" class="chart-section">
              <div class="mb-3">
                <div class="card">
                  <div class="card-body">
                    <h6 class="mb-0">HJE by Area</h6>
                    <p class="text-sm">(<span class="font-weight-bolder">All Area</span>) Harga terbanyak</p>
                    <div class="chart">
                      <canvas id="chart-bars" class="chart-canvas" height="467"></canvas>
                    </div>
                    <hr class="dark horizontal">
                    <div class="d-flex">
                      <i class="material-symbols-rounded text-sm my-auto me-1">schedule</i>
                      <p class="mb-0 text-sm">(last updated)</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          <?php endif; ?>
        </div>

        <div class="col-md-6 mb-3">
          <div class="card">
            <div class="card-header p-2 ps-3">
                <div class="d-flex align-items-center gap-2 mb-2">

                  <select class="form-select fw-bold" id="hje-selector" name="hje_selector" style="width: auto; font-size: 1rem;">
                    <option value="nasional" <?= $hje_selector === 'nasional' ? 'selected' : '' ?>>HJE Nasional</option>
                    <option value="regional" <?= $hje_selector === 'regional' ? 'selected' : '' ?>>HJE Regional</option>
                  </select>

                  <div id="regional-dropdown-container" class="<?= $hje_selector === 'regional' ? '' : 'd-none' ?>">
                    <select class="form-select form-select-sm" id="regional-selector" name="regional_selector" style="width: auto;">
                      <option disabled <?= !$filter_regional ? 'selected' : '' ?>>Pilih Regional</option>
                      <option value="All" <?= $filter_regional === 'All' ? 'selected' : '' ?>>All</option>
                      <option value="1" <?= $filter_regional === '1' ? 'selected' : '' ?>>Reg 1</option>
                      <option value="2" <?= $filter_regional === '2' ? 'selected' : '' ?>>Reg 2</option>
                      <option value="3" <?= $filter_regional === '3' ? 'selected' : '' ?>>Reg 3</option>
                      <option value="4" <?= $filter_regional === '4' ? 'selected' : '' ?>>Reg 4</option>
                      <option value="5" <?= $filter_regional === '5' ? 'selected' : '' ?>>Reg 5</option>
                      <option value="6" <?= $filter_regional === '6' ? 'selected' : '' ?>>Reg 6</option>
                    </select>
                  </div>
                </div>

              <p class="text-sm">Harga terbanyak</p>
              <div class="chart">
                <canvas id="chart-pie-nasional" class="chart-canvas" height="585" style="max-width: 100%;"></canvas>
              </div>
              <hr class="dark horizontal">
              <div class="d-flex">
                <i class="material-symbols-rounded text-sm my-auto me-1">schedule</i>
                <p class="mb-0 text-sm">(last updated)</p>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-12 mb-3">
          <div class="card">
            <div class="card-body">
              <h6 class="mb-0">HJE by Brand</h6>
              <p class="text-sm">Harga terbanyak <?= $hasKategori ? "untuk kategori <strong>" . esc($filter_kategori) . "</strong>" : '' ?></p>
              <div class="chart">
                <canvas id="chart-line-brand" class="chart-canvas" height="500"></canvas>
              </div>
              <hr class="dark horizontal">
              <div class="d-flex">
                <i class="material-symbols-rounded text-sm my-auto me-1">schedule</i>
                <p class="mb-0 text-sm">(last updated)</p>
              </div>
            </div>
          </div>
        </div>

      <?php elseif ($hasKategori): ?>
        <div class="col-md-12 mb-3">
          <div class="card">
            <div class="card-body">
              <h6 class="mb-0">HJE by Brand</h6>
              <p class="text-sm">Harga terbanyak untuk kategori <strong><?= esc($filter_kategori) ?></strong></p>
              <div class="chart">
                <canvas id="chart-line-brand-kategori" class="chart-canvas" height="500"></canvas>
              </div>
              <hr class="dark horizontal">
              <div class="d-flex">
                <i class="material-symbols-rounded text-sm my-auto me-1">schedule</i>
                <p class="mb-0 text-sm">(last updated)</p>
              </div>
            </div>
          </div>
        </div>

      <?php else: ?>
        <div class="col-md-6 d-flex flex-column">
          <div class="row">
            <div class="col-md-6 mb-3">
              <div class="card h-100">
                <div class="card-header p-2 ps-3">
                  <div class="d-flex justify-content-between">
                    <div>
                      <p class="text-sm mb-0 text-capitalize">Total N Outlet</p>
                      <h4 class="mb-0"><?= esc($total_outlet) ?></h4>
                    </div>
                    <div class="icon icon-md icon-shape bg-gradient-dark shadow-dark shadow text-center border-radius-lg">
                      <i class="material-symbols-rounded opacity-10">weekend</i>
                    </div>
                  </div>
                </div>
                <hr class="dark horizontal my-0">
                <div class="card-footer p-2 ps-3">
                  <p class="mb-0 text-sm"><span class="text-success font-weight-bolder">(value)</span> (keterangan)</p>
                </div>
              </div>
            </div>

            <div class="col-md-6 mb-3">
              <div class="card h-100">
                <div class="card-header p-2 ps-3">
                  <div class="d-flex justify-content-between">
                    <div>
                      <p class="text-sm mb-0 text-capitalize">Total Brand</p>
                      <h4 class="mb-0"><?= esc($total_brand) ?></h4>
                    </div>
                    <div class="icon icon-md icon-shape bg-gradient-dark shadow-dark shadow text-center border-radius-lg">
                      <i class="material-symbols-rounded opacity-10">person</i>
                    </div>
                  </div>
                </div>
                <hr class="dark horizontal my-0">
                <div class="card-footer p-2 ps-3">
                  <p class="mb-0 text-sm"><span class="text-success font-weight-bolder">(value)</span> (keterangan)</p>
                </div>
              </div>
            </div>
          </div>

          <?php if ($hje_selector === 'nasional'): ?>
            <div id="chartRegional" class="chart-section">
              <div class="mb-3">
                <div class="card">
                  <div class="card-body">
                    <h6 class="mb-0">HJE by Regional</h6>
                    <p class="text-sm">(<span class="font-weight-bolder">All Regional</span>) Harga terbanyak</p>
                    <div class="chart">
                      <canvas id="chart-bars" class="chart-canvas" height="467"></canvas>
                    </div>
                    <hr class="dark horizontal">
                    <div class="d-flex">
                      <i class="material-symbols-rounded text-sm my-auto me-1">schedule</i>
                      <p class="mb-0 text-sm">(last updated)</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          <?php elseif ($hje_selector === 'regional'): ?>
            <div id="chartArea" class="chart-section">
              <div class="mb-3">
                <div class="card">
                  <div class="card-body">
                    <h6 class="mb-0">HJE by Area</h6>
                    <p class="text-sm">(<span class="font-weight-bolder">All Area</span>) Harga terbanyak</p>
                    <div class="chart">
                      <canvas id="chart-bars" class="chart-canvas" height="467"></canvas>
                    </div>
                    <hr class="dark horizontal">
                    <div class="d-flex">
                      <i class="material-symbols-rounded text-sm my-auto me-1">schedule</i>
                      <p class="mb-0 text-sm">(last updated)</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          <?php endif; ?>
        </div>

        <div class="col-md-6 mb-3">
          <div class="card">
            <div class="card-header p-2 ps-3">
                <div class="d-flex align-items-center gap-2 mb-2">

                  <select class="form-select fw-bold" id="hje-selector" name="hje_selector" style="width: auto; font-size: 1rem;">
                    <option value="nasional" <?= $hje_selector === 'nasional' ? 'selected' : '' ?>>HJE Nasional</option>
                    <option value="regional" <?= $hje_selector === 'regional' ? 'selected' : '' ?>>HJE Regional</option>
                  </select>

                  <div id="regional-dropdown-container" class="<?= $hje_selector === 'regional' ? '' : 'd-none' ?>">
                    <select class="form-select form-select-sm" id="regional-selector" name="regional_selector" style="width: auto;">
                      <option disabled <?= !$filter_regional ? 'selected' : '' ?>>Pilih Regional</option>
                      <option value="All" <?= $filter_regional === 'All' ? 'selected' : '' ?>>All</option>
                      <option value="1" <?= $filter_regional === '1' ? 'selected' : '' ?>>Reg 1</option>
                      <option value="2" <?= $filter_regional === '2' ? 'selected' : '' ?>>Reg 2</option>
                      <option value="3" <?= $filter_regional === '3' ? 'selected' : '' ?>>Reg 3</option>
                      <option value="4" <?= $filter_regional === '4' ? 'selected' : '' ?>>Reg 4</option>
                      <option value="5" <?= $filter_regional === '5' ? 'selected' : '' ?>>Reg 5</option>
                      <option value="6" <?= $filter_regional === '6' ? 'selected' : '' ?>>Reg 6</option>
                    </select>
                  </div>
                </div>

              <p class="text-sm">Harga terbanyak</p>
              <div class="chart">
                <canvas id="chart-pie-nasional" class="chart-canvas" height="585" style="max-width: 100%;"></canvas>
              </div>
              <hr class="dark horizontal">
              <div class="d-flex">
                <i class="material-symbols-rounded text-sm my-auto me-1">schedule</i>
                <p class="mb-0 text-sm">(last updated)</p>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-12 mb-3">
          <div class="card">
            <div class="card-body">
              <h6 class="mb-0">HJE by Brand</h6>
              <p class="text-sm">Harga terbanyak <?= $hasKategori ? "untuk kategori <strong>" . esc($filter_kategori) . "</strong>" : '' ?></p>
              <div class="chart">
                <canvas id="chart-line-brand" class="chart-canvas" height="500"></canvas>
              </div>
              <hr class="dark horizontal">
              <div class="d-flex">
                <i class="material-symbols-rounded text-sm my-auto me-1">schedule</i>
                <p class="mb-0 text-sm">(last updated)</p>
              </div>
            </div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </form>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const pieDataNasional = <?= json_encode($harga_terbanyak_nasional ?? []) ?>;
  const brandLabelsKategori = <?= json_encode(array_column($harga_terbanyak_brand ?? [], 'brand')) ?>;
  const hargaValuesKategori = <?= json_encode(array_column($harga_terbanyak_brand ?? [], 'harga')) ?>;

  console.log("Pie Data Nasional:", brandLabelsKategori);
</script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const hjeSelector = '<?= $hje_selector ?>';

    // Chart Bar (Area/Regional)
    const ctxBar = document.getElementById('chart-bars');
    if (ctxBar) {
      const chartData = <?= json_encode($hje_selector === 'regional' ? ($chart_area ?? []) : ($chart_regional ?? [])) ?>;
      const labels = chartData.map(item =>
        item.area ? 'Area ' + item.area : 'Regional ' + item.regional
      );
      const data = chartData.map(item => item.harga);
      const persentaseData = chartData.map(item => item.persentase);
      console.log(data);
      new Chart(ctxBar, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: 'Harga',
          data: data,
          backgroundColor: hjeSelector === 'regional'
            ? 'rgba(255, 99, 132, 0.7)'
            : 'rgba(255, 99, 132, 0.7)',
          // Simpan jumlah dan total_outlet dalam custom dataset property
          jumlahData: chartData.map(item => item.jumlah),
          totalOutletData: chartData.map(item => item.total_outlet)
        }]
      },
      options: {
        maintainAspectRatio: false,
        responsive: true,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: function(context) {
                const harga = context.raw;
                const index = context.dataIndex;
                const jumlah = context.dataset.jumlahData[index];
                const totalOutlet = context.dataset.totalOutletData[index];
                const persentase = totalOutlet > 0
                  ? ((jumlah / totalOutlet) * 100).toFixed(1)
                  : 0;

                return `Harga: ${harga.toLocaleString()}`;
              }
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            title: {
              display: true,
              text: 'Harga'
            }
          }
        }
      }
    });
    }
  });
</script>
<script>
  const ctxLine = document.getElementById('chart-line-brand');
  if (ctxLine) {
    // Data dari PHP
    const lineDataRaw = <?= json_encode($harga_terbanyak_brand ?? []) ?>;

    // Filter dari PHP ke JS
    const filterKategori = '<?= $filter_kategori ?>';
    const filterBrand = '<?= $filter_brand ?>';
    const hjeSelector = '<?= $hje_selector ?>';
    const filterRegional = '<?= $filter_regional ?>';

    let labels = [];
    let data = [];

    // Kondisi: Jika tidak ada filter spesifik, group berdasarkan brand
    if (
      !filterKategori || 
      !filterBrand || 
      filterKategori === 'All' || 
      filterBrand === 'All'
    ) {
      const grouped = {};
      lineDataRaw.forEach(item => {
        if (!grouped[item.brand] || item.jumlah > grouped[item.brand].jumlah) {
          grouped[item.brand] = { harga: item.harga, jumlah: item.jumlah };
        }
      });

      labels = Object.keys(grouped).sort();
      data = labels.map(brand => grouped[brand].harga);
    } else {
      // Jika ada filter lengkap (brand dan kategori), group by week
      const grouped = {};
      lineDataRaw.forEach(item => {
        if (!grouped[item.week] || item.jumlah > grouped[item.week].jumlah) {
          grouped[item.week] = { harga: item.harga, jumlah: item.jumlah };
        }
      });

      labels = Object.keys(grouped).sort();
      data = labels.map(week => grouped[week].harga);
    }

    // Tentukan judul label X
    let xAxisTitle = 'Brand';
    if (filterKategori && filterBrand && filterKategori !== 'All' && filterBrand !== 'All') {
      xAxisTitle = 'Week';
    }

    // Tentukan label chart berdasarkan selector
    let chartLabel = 'Harga Terbanyak';
    if (hjeSelector === 'regional' && filterRegional && filterRegional !== 'All') {
      chartLabel += ` - Regional ${filterRegional}`;
    } else if (hjeSelector === 'regional') {
      chartLabel += ' - Regional (All)';
    } else {
      chartLabel += ' - Nasional';
    }

    new Chart(ctxLine.getContext('2d'), {
      type: 'line',
      data: {
        labels: labels,
        datasets: [{
          label: chartLabel,
          data: data,
          fill: false,
          borderColor: '#36A2EB',
          backgroundColor: '#36A2EB',
          tension: 0.3,
          pointRadius: 4,
          pointHoverRadius: 6,
        }]
      },
      options: {
        maintainAspectRatio: false,
        responsive: true,
        plugins: {
          legend: {
            display: true,
            position: 'top',
          },
          tooltip: {
            callbacks: {
              label: function(context) {
                return `Harga: ${context.raw}`;
              }
            }
          }
        },
        scales: {
          y: {
            beginAtZero: false,
            title: {
              display: true,
              text: 'Harga'
            }
          },
          x: {
            title: {
              display: true,
              text: xAxisTitle
            }
          }
        }
      }
    });
  }
</script>

<script>
  const ctxBrandKategori = document.getElementById('chart-line-brand-kategori').getContext('2d');

  new Chart(ctxBrandKategori, {
    type: 'line',
    data: {
      labels: brandLabelsKategori,
      datasets: [{
        label: 'Harga Terbanyak',
        data: hargaValuesKategori,
        fill: false,
        borderColor: '#36A2EB',
        backgroundColor: '#36A2EB',
        tension: 0.3,
        pointRadius: 4,
        pointHoverRadius: 6,
      }]
    },
    options: {
      maintainAspectRatio: false,
      responsive: true,
      plugins: {
        legend: {
          display: true,
          position: 'top',
        },
        tooltip: {
          callbacks: {
            label: function(context) {
              return `Harga: Rp${context.raw.toLocaleString()}`;
            }
          }
        }
      },
      scales: {
        y: {
          beginAtZero: false,
          title: {
            display: true,
            text: 'Harga (Rp)'
          }
        },
        x: {
          title: {
            display: true,
            text: 'Brand'
          }
        }
      }
    }
  });
</script>
<script>
  $(document).ready(function() {
    $('#filter_brand').select2({
      placeholder: "-- Brand --",
      allowClear: true,
      width: '100%'
    });

    $('#filter_kategori').select2({
      placeholder: "-- Kategori --",
      minimumResultsForSearch: Infinity,
      width: 'resolve'
    });
  });
</script>

<script>
  const hjeSelector = document.getElementById('hje-selector');
  const regionalContainer = document.getElementById('regional-dropdown-container');
  const form = document.getElementById('filter-form');

  hjeSelector.addEventListener('change', function () {
    form.submit(); // trigger reload
  });

  document.getElementById('regional-selector').addEventListener('change', function () {
    form.submit(); // trigger reload
  });

  window.addEventListener('DOMContentLoaded', () => {
    if (hjeSelector.value === 'regional') {
      regionalContainer.classList.remove('d-none');
    } else {
      regionalContainer.classList.add('d-none');
    }
  });
</script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const dataHargaNasional = <?= json_encode($harga_terbanyak_nasional ?? []) ?>;

    const labels = dataHargaNasional.map(item => item.harga);
    const jumlahData = dataHargaNasional.map(item => item.jumlah);
    const persentaseData = dataHargaNasional.map(item => item.persentase);

    const ctx = document.getElementById('chart-pie-nasional').getContext('2d');
    new Chart(ctx, {
        type: 'bar', // tipe dasar bar
        data: {
            labels: labels.map(h => 'Rp ' + parseInt(h).toLocaleString('id-ID')),
            datasets: [
                {
                    label: 'Jumlah Outlet',
                    data: jumlahData,
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                    order: 2,               // bar digambar setelah line
                    barPercentage: 0.6,     // lebar bar supaya gak full, biar line terlihat
                    categoryPercentage: 0.6,
                    borderRadius: 4
                },
                {
                    label: 'Persentase (%)',
                    data: persentaseData,
                    type: 'line',
                    yAxisID: 'yPersen',
                    backgroundColor: 'rgba(255, 99, 132, 0.4)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    fill: false,
                    order: 1,               // line digambar duluan supaya bar tdk nutup penuh
                    tension: 0.3,           // garis smooth
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    pointBackgroundColor: 'rgba(255, 99, 132, 1)'
                }
            ]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Jumlah Outlet' }
                },
                yPersen: {
                    position: 'right',
                    beginAtZero: true,
                    min: 0,
                    max: 100,
                    title: { display: true, text: 'Persentase (%)' },
                    ticks: { callback: value => value + '%' }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.dataset.label || '';
                            const value = context.raw;
                            if (label === 'Persentase (%)') {
                                return `${label}: ${value.toFixed(2)}%`;
                            } else {
                                return `${label}: ${value}`;
                            }
                        }
                    }
                },
                legend: {
                    position: 'top'
                },
                title: {
                    display: true,
                    text: 'Top 5 Harga Terbanyak Nasional (Outlet & Persentase)'
                }
            }
        }
    });
});
</script>
<script>
  $('#filter_kategori').on('change', function () {
  const selectedKategori = $(this).val();
  const $brandSelect = $('#filter_brand');

  $.ajax({
    url: '<?= site_url('get-brands-by-kategori') ?>',
    method: 'GET',
    data: { kategori: selectedKategori },
    success: function (data) {
      // Destroy select2 instance dulu
      $brandSelect.select2('destroy');

      // Kosongkan & tambahkan kembali opsi
      $brandSelect.empty();
      $brandSelect.append('<option value="">-- Brand --</option>');
      $brandSelect.append('<option value="All">All</option>');

      data.forEach(function (item) {
        $brandSelect.append(`<option value="${item.brand}">${item.brand}</option>`);
      });

      // Inisialisasi ulang select2
      $brandSelect.select2({
        placeholder: "-- Brand --",
        allowClear: true,
        width: '100%'
      });
    },
    error: function (xhr, status, error) {
      console.error(error);
      alert('Gagal mengambil data brand.');
    }
  });
});

</script>

<?= $this->endSection() ?>

