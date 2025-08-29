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
                  <div class="card-body p-2 ps-3">
                    <div class="d-flex align-items-center gap-2 mb-2">

                      <h6 class="mb-0">HJE by Area</h6>
                      <div id="area-dropdown-container" class="<?= $hje_selector === 'regional' ? '' : 'd-none' ?>">
                        <select name="area_selector" id="area_selector" class="form-select select2" style="width: 100%;">
                          <option value="" disabled>Pilih Area</option>
                          <option value="All" <?= (strtolower($area_selector) === 'all') ? 'selected' : '' ?>>All</option>
                          <?php foreach ($list_area as $area): ?>
                            <option value="<?= $area['id'] ?>" <?= ($area['id'] == $area_selector) ? 'selected' : '' ?>>
                              <?= $area['nama'] ?>
                            </option>
                          <?php endforeach; ?>
                        </select>
                      </div>
                    </div>
                    <?php if ($area_selector !== 'All' || !empty($area_selector)): ?>
                      <p class="text-sm">(<span class="font-weight-bolder">By Rayon</span>) Harga terbanyak</p>
                      <div class="chart">
                        <canvas id="chart-rayon" class="chart-canvas" height="467"></canvas>
                      </div>
                    <?php else:?>
                      <p class="text-sm">(<span class="font-weight-bolder">All Area</span>) Harga terbanyak</p>
                      <div class="chart">
                        <canvas id="chart-bars" class="chart-canvas" height="467"></canvas>
                      </div>
                    <?php endif; ?>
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
                  <div class="card-body p-2 ps-3">
                    <div class="d-flex align-items-center gap-2 mb-2">

                      <h6 class="mb-0">HJE by Area</h6>
                      <div id="area-dropdown-container" class="<?= $hje_selector === 'regional' ? '' : 'd-none' ?>">
                        <select name="area_selector" id="area_selector" class="form-select select2" style="width: 100%;">
                          <option value="" disabled>Pilih Area</option>
                          <option value="All" <?= ($area_selector == "All") ? 'selected' : '' ?>>All</option>
                          <?php foreach ($list_area as $area): ?>
                            <option value="<?= $area['id'] ?>" <?= ($area['id'] == $area_selector) ? 'selected' : '' ?>>
                              <?= $area['nama'] ?>
                            </option>
                          <?php endforeach; ?>
                        </select>
                      </div>
                    </div>
                    <?php if ($area_selector !== 'All' && !empty($area_selector)): ?>
                      <p class="text-sm">(<span class="font-weight-bolder">By Rayon</span>) Harga terbanyak</p>
                      <div class="chart">
                        <canvas id="chart-rayon" class="chart-canvas" height="467"></canvas>
                      </div>
                    <?php else:?>
                      <p class="text-sm">(<span class="font-weight-bolder">All Area</span>) Harga terbanyak</p>
                      <div class="chart">
                        <canvas id="chart-bars" class="chart-canvas" height="467"></canvas>
                      </div>
                    <?php endif; ?>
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
  document.addEventListener('DOMContentLoaded', function () {
    // Inisialisasi Data dari PHP
    const pieDataNasional = <?= json_encode($harga_terbanyak_nasional ?? []) ?>;
    const brandLabelsKategori = <?= json_encode(array_column($harga_terbanyak_brand ?? [], 'brand')) ?>;
    const hargaValuesKategori = <?= json_encode(array_column($harga_terbanyak_brand ?? [], 'harga')) ?>;
    const hjeSelectorValue = '<?= $hje_selector ?>';
    const filterKategori = '<?= $filter_kategori ?>';
    const filterBrand = '<?= $filter_brand ?>';
    const filterRegional = '<?= $filter_regional ?>';

    // Chart Rayon
    const ctxRayon = document.getElementById('chart-rayon');
    if (ctxRayon) {
      const dataRayon = <?= json_encode($chart_area_filtered ?? []) ?>;

      const labels = dataRayon.map(i => 'Rayon ' + i.rayon);
      const harga = dataRayon.map(i => i.harga);
      const jumlah = dataRayon.map(i => i.jumlah);
      const totalOutlet = dataRayon.map(i => i.total_outlet);
      const persentase = dataRayon.map(i => i.persentase); // nilai 0-100 (sudah dihitung di controller)

      new Chart(ctxRayon.getContext('2d'), {
        type: 'bar',
        data: {
          labels,
          datasets: [
            {
              label: 'Harga',
              data: harga,
              backgroundColor: 'rgba(75, 192, 192, 0.7)',
              borderRadius: 4,
              barPercentage: 0.6,
              categoryPercentage: 0.6,
              yAxisID: 'y'
            },
            {
              label: 'Persentase (%)',
              data: persentase,
              type: 'line',
              yAxisID: 'yPersen',
              borderColor: 'rgba(255, 99, 132, 1)',
              backgroundColor: 'rgba(255, 99, 132, 0.4)',
              tension: 0.3,
              pointRadius: 5,
              pointHoverRadius: 7,
              order: 1
            }
          ]
        },
        options: {
          maintainAspectRatio: false,
          responsive: true,
          scales: {
            y: {
              beginAtZero: true,
              title: {
                display: true,
                text: 'Harga (Rp)'
              }
            },
            yPersen: {
              beginAtZero: true,
              max: 100,
              position: 'right',
              title: {
                display: true,
                text: 'Persentase (%)'
              },
              ticks: {
                callback: value => value + '%'
              },
              grid: {
                drawOnChartArea: false // supaya tidak tabrakan dengan sumbu kiri
              }
            }
          },
          plugins: {
            legend: { display: true },
            tooltip: {
              callbacks: {
                label: ctx => {
                  if (ctx.dataset.label === 'Persentase (%)') {
                    return `Persentase: ${ctx.raw.toFixed(2)}%`;
                  } else {
                    return `Harga: Rp${ctx.raw.toLocaleString()}`;
                  }
                }
              }
            }
          }
        }
      });
    }

    // Chart Bar: Area / Regional
    const ctxBar = document.getElementById('chart-bars');
    if (ctxBar) {
      const dataSource = <?= json_encode($hje_selector === 'regional' ? ($chart_area ?? []) : ($chart_regional ?? [])) ?>;
      const labels = dataSource.map(i => i.area ? 'Area ' + i.area : 'Regional ' + i.regional);
      new Chart(ctxBar, {
        type: 'bar',
        data: {
          labels,
          datasets: [{
            label: 'Harga',
            data: dataSource.map(i => i.harga),
            backgroundColor: 'rgba(255, 99, 132, 0.7)',
            jumlahData: dataSource.map(i => i.jumlah),
            totalOutletData: dataSource.map(i => i.total_outlet)
          }]
        },
        options: {
          maintainAspectRatio: false,
          responsive: true,
          plugins: {
            legend: { display: false },
            tooltip: {
              callbacks: {
                label: ctx => `Harga: ${ctx.raw.toLocaleString()}`
              }
            }
          },
          scales: {
            y: { beginAtZero: true, title: { display: true, text: 'Harga' } }
          }
        }
      });
    }

    // Chart Line: Brand / Mingguan
    const ctxLine = document.getElementById('chart-line-brand');
    if (ctxLine) {
      const raw = <?= json_encode($harga_terbanyak_brand ?? []) ?>;
      let labels = [], data = [];

      if (!filterKategori || !filterBrand || filterKategori === 'All' || filterBrand === 'All') {
        const grouped = {};
        raw.forEach(i => { if (!grouped[i.brand] || i.jumlah > grouped[i.brand].jumlah) grouped[i.brand] = i; });
        labels = Object.keys(grouped).sort();
        data = labels.map(l => grouped[l].harga);
      } else {
        const grouped = {};
        raw.forEach(i => { if (!grouped[i.week] || i.jumlah > grouped[i.week].jumlah) grouped[i.week] = i; });
        labels = Object.keys(grouped).sort();
        data = labels.map(l => grouped[l].harga);
      }

      const label = `Harga Terbanyak - ${hjeSelectorValue === 'regional' ? `Regional ${filterRegional || '(All)'}` : 'Nasional'}`;
      const xTitle = (filterKategori && filterBrand && filterKategori !== 'All' && filterBrand !== 'All') ? 'Week' : 'Brand';

      new Chart(ctxLine, {
        type: 'line',
        data: {
          labels,
          datasets: [{
            label,
            data,
            borderColor: '#36A2EB',
            backgroundColor: '#36A2EB',
            tension: 0.3,
            pointRadius: 4,
            pointHoverRadius: 6
          }]
        },
        options: {
          maintainAspectRatio: false,
          responsive: true,
          plugins: {
            tooltip: {
              callbacks: { label: ctx => `Harga: ${ctx.raw}` }
            }
          },
          scales: {
            y: { title: { display: true, text: 'Harga' } },
            x: { title: { display: true, text: xTitle } }
          }
        }
      });
    }

    // Chart Line: Brand per Kategori
    const ctxKategori = document.getElementById('chart-line-brand-kategori');
    if (ctxKategori) {
      new Chart(ctxKategori.getContext('2d'), {
        type: 'line',
        data: {
          labels: brandLabelsKategori,
          datasets: [{
            label: 'Harga Terbanyak',
            data: hargaValuesKategori,
            borderColor: '#36A2EB',
            backgroundColor: '#36A2EB',
            tension: 0.3,
            pointRadius: 4,
            pointHoverRadius: 6
          }]
        },
        options: {
          maintainAspectRatio: false,
          responsive: true,
          plugins: {
            tooltip: {
              callbacks: { label: ctx => `Harga: Rp${ctx.raw.toLocaleString()}` }
            }
          },
          scales: {
            y: { title: { display: true, text: 'Harga (Rp)' } },
            x: { title: { display: true, text: 'Brand' } }
          }
        }
      });
    }

    // Chart Pie Nasional (Bar + Line)
    const ctxPie = document.getElementById('chart-pie-nasional');
    if (ctxPie) {
      const labels = pieDataNasional.map(i => 'Rp ' + parseInt(i.harga).toLocaleString('id-ID'));
      const jumlah = pieDataNasional.map(i => i.jumlah);
      const persen = pieDataNasional.map(i => i.persentase);

      new Chart(ctxPie.getContext('2d'), {
        type: 'bar',
        data: {
          labels,
          datasets: [
            {
              label: 'Jumlah Outlet',
              data: jumlah,
              backgroundColor: 'rgba(54, 162, 235, 0.7)',
              borderColor: 'rgba(54, 162, 235, 1)',
              order: 2,
              barPercentage: 0.6,
              categoryPercentage: 0.6,
              borderRadius: 4
            },
            {
              label: 'Persentase (%)',
              data: persen,
              type: 'line',
              yAxisID: 'yPersen',
              borderColor: 'rgba(255,99,132,1)',
              backgroundColor: 'rgba(255,99,132,0.4)',
              tension: 0.3,
              order: 1,
              pointRadius: 5,
              pointHoverRadius: 7
            }
          ]
        },
        options: {
          maintainAspectRatio: false,
          responsive: true,
          scales: {
            y: { title: { display: true, text: 'Jumlah Outlet' } },
            yPersen: {
              position: 'right',
              beginAtZero: true,
              max: 100,
              title: { display: true, text: 'Persentase (%)' },
              ticks: { callback: val => val + '%' }
            }
          },
          plugins: {
            tooltip: {
              callbacks: {
                label: ctx => {
                  return ctx.dataset.label === 'Persentase (%)'
                    ? `Persentase: ${ctx.raw.toFixed(2)}%`
                    : `Jumlah Outlet: ${ctx.raw}`;
                }
              }
            },
            title: {
              display: true,
              text: 'Top 5 Harga Terbanyak Nasional (Outlet & Persentase)'
            }
          }
        }
      });
    }

    // Tampilkan dropdown regional jika dipilih
    const hjeSelector = document.getElementById('hje-selector');
    const regionalContainer = document.getElementById('regional-dropdown-container');
    const form = document.getElementById('filter-form');
    if (hjeSelector) {
      if (hjeSelector.value === 'regional') regionalContainer?.classList.remove('d-none');
      hjeSelector.addEventListener('change', () => form.submit());
    }
    document.getElementById('regional-selector')?.addEventListener('change', () => form.submit());
    $('#area_selector').on('change', function () {
      $('#filter-form').submit();
    });

  });
</script>

<script>
  $(document).ready(function () {
    // Inisialisasi Select2
    $('#filter_brand, #filter_kategori').select2({
      placeholder: "-- Brand / Kategori --",
      allowClear: true,
      width: '100%'
    });

    // Filter brand berdasarkan kategori
    $('#filter_kategori').on('change', function () {
      const kategori = $(this).val();
      $.ajax({
        url: '<?= site_url('get-brands-by-kategori') ?>',
        method: 'GET',
        data: { kategori },
        success: function (data) {
          const $brand = $('#filter_brand');
          $brand.select2('destroy').empty().append('<option value="">-- Brand --</option><option value="All">All</option>');
          data.forEach(item => $brand.append(`<option value="${item.brand}">${item.brand}</option>`));
          $brand.select2({ placeholder: "-- Brand --", allowClear: true, width: '100%' });
        },
        error: (xhr, status, err) => {
          console.error(err);
          alert('Gagal mengambil data brand.');
        }
      });
    });

    $('#regional_selector').on('change', function () {
      const regional = $(this).val();
      $.ajax({
        url: '<?= site_url('get-areas-by-regional') ?>',
        method: 'GET',
        data: { regional_selector: regional }, // ← PERBAIKI INI
        success: function (data) {
          const $areaSelect = $('#area_selector');
          $areaSelect.select2('destroy').empty().append('<option value="">Pilih Area</option><option value="All">All</option>');
          data.forEach(item => $areaSelect.append(`<option value="${item.area}">${item.area}</option>`));
          $areaSelect.select2({ placeholder: "Pilih Area", allowClear: true, width: '100%' });
        },
        error: (xhr, status, err) => {
          console.error(err);
          alert('Gagal mengambil data area.');
        }
      });
    });
  });
</script>


<?= $this->endSection() ?>

