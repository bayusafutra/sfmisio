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
  <form method="GET" action="">
    <div class="row mb-xl-2 mt-2">
      <div class="col-12">
        <div class="card h-100">
          <div class="card-header p-3">
            <p class="text-bold mb-0 text-capitalize">Filter by:</p>
            <div class="row g-2">
              <div class="col-md-5 col-12">
                <select name="filter_kategori" id="filter_kategori" class="form-select select2-no-search" style="width: 100%;">
                  <option value="">-- Kategori --</option>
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
  </form>

  <?php
    $hasKategori = !empty($filter_kategori);
    $hasBrand    = !empty($filter_brand);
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

        <div id="chartRegional" class="chart-section">
          <div class="mb-3">
            <div class="card">
              <div class="card-body">
                <h6 class="mb-0">HJE by Regional</h6>
                <p class="text-sm">(<span class="font-weight-bolder">All Regional</span>) Harga terbanyak</p>
                <div class="chart">
                  <canvas id="chart-bars" class="chart-canvas" height="175"></canvas>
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

        <div id="chartArea" class="chart-section d-none">
          <div class="mb-3">
            <div class="card">
              <div class="card-body">
                <h6 class="mb-0">HJE by Area</h6>
                <p class="text-sm">(<span class="font-weight-bolder">All Area</span>) Harga terbanyak</p>
                <div class="chart">
                  <canvas id="chart-bars-area" class="chart-canvas" height="175"></canvas>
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
      </div>

      <div class="col-md-6 mb-3">
        <div class="card">
          <div class="card-header p-2 ps-3">
            <div class="d-flex align-items-center gap-2 mb-2">
              <select class="form-select fw-bold" id="hje-selector" style="width: auto; font-size: 1rem;">
                <option value="nasional" selected>HJE Nasional</option>
                <option value="regional">HJE Regional</option>
              </select>

              <div id="regional-dropdown-container" class="d-none">
                <select class="form-select form-select-sm" id="regional-selector" style="width: auto;">
                  <option selected disabled>Pilih Regional</option>
                  <option value="All">All</option>
                  <option value="1">Reg 1</option>
                  <option value="2">Reg 2</option>
                  <option value="3">Reg 3</option>
                  <option value="4">Reg 4</option>
                  <option value="5">Reg 5</option>
                  <option value="6">Reg 6</option>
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

        <div id="chartRegional" class="chart-section">
          <div class="mb-3">
            <div class="card">
              <div class="card-body">
                <h6 class="mb-0">HJE by Regional</h6>
                <p class="text-sm">(<span class="font-weight-bolder">All Regional</span>) Harga terbanyak</p>
                <div class="chart">
                  <canvas id="chart-bars" class="chart-canvas" height="175"></canvas>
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

        <div id="chartArea" class="chart-section d-none">
          <div class="mb-3">
            <div class="card">
              <div class="card-body">
                <h6 class="mb-0">HJE by Area</h6>
                <p class="text-sm">(<span class="font-weight-bolder">All Area</span>) Harga terbanyak</p>
                <div class="chart">
                  <canvas id="chart-bars-area" class="chart-canvas" height="175"></canvas>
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
      </div>

      <div class="col-md-6 mb-3">
        <div class="card">
          <div class="card-header p-2 ps-3">
            <div class="d-flex align-items-center gap-2 mb-2">
              <select class="form-select fw-bold" id="hje-selector" style="width: auto; font-size: 1rem;">
                <option value="nasional" selected>HJE Nasional</option>
                <option value="regional">HJE Regional</option>
              </select>

              <div id="regional-dropdown-container" class="d-none">
                <select class="form-select form-select-sm" id="regional-selector" style="width: auto;">
                  <option selected disabled>Pilih Regional</option>
                  <option value="All">All</option>
                  <option value="1">Reg 1</option>
                  <option value="2">Reg 2</option>
                  <option value="3">Reg 3</option>
                  <option value="4">Reg 4</option>
                  <option value="5">Reg 5</option>
                  <option value="6">Reg 6</option>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const hargaLabels = <?= json_encode(array_column($harga_terbanyak_nasional, 'harga')) ?>;
  const jumlahData = <?= json_encode(array_column($harga_terbanyak_nasional, 'jumlah')) ?>;
  const brandLabelsKategori = <?= json_encode(array_column($harga_terbanyak_brand, 'brand')) ?>;
  const hargaValuesKategori = <?= json_encode(array_column($harga_terbanyak_brand, 'harga')) ?>;
  const regionalLabels = <?= json_encode(array_column($harga_terbanyak_reg, 'regional')) ?>;
  const hargaValuesRegional = <?= json_encode(array_column($harga_terbanyak_reg, 'harga')) ?>;
  const hargaBrandData = <?= json_encode($harga_terbanyak_brand) ?>;
  const brandLabels = [...new Set(hargaBrandData.map(item => item.week))];
  const hargaValues = brandLabels.map(week => {
    const found = hargaBrandData.find(item => item.week === week);
    return found ? found.harga : null;
  });
  const areaLabels = <?= json_encode(array_column($harga_terbanyak_area, 'area')) ?>;
  const hargaValuesArea = <?= json_encode(array_column($harga_terbanyak_area, 'harga')) ?>;
</script>
<script>
  const ctx = document.getElementById('chart-pie-nasional').getContext('2d');

  new Chart(ctx, {
    type: 'pie',
    data: {
      labels: hargaLabels,
      datasets: [{
        label: 'Jumlah',
        data: jumlahData,
        backgroundColor: [
          '#FF6384',
          '#36A2EB',
          '#FFCE56',
          '#4BC0C0',
          '#9966FF'
        ],
        hoverOffset: 4
      }]
    },
    options: {
      maintainAspectRatio: false,
      responsive: true,
      plugins: {
        legend: {
          position: 'bottom',
        },
        tooltip: {
          callbacks: {
            label: function(context) {
              return `${context.label}: ${context.raw}`;
            }
          }
        }
      }
    }
  });

  const ctxBrand = document.getElementById('chart-line-brand').getContext('2d');

  new Chart(ctxBrand, {
    type: 'line',
    data: {
      labels: brandLabels,
      datasets: [{
        label: 'Harga Terbanyak',
        data: hargaValues,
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
            text: 'Week'
          }
        }
      }
    }
  });

  const ctxBar = document.getElementById('chart-bars').getContext('2d');

  new Chart(ctxBar, {
    type: 'bar',
    data: {
      labels: regionalLabels,
      datasets: [{
        label: 'Harga Terbanyak',
        data: hargaValuesRegional,
        backgroundColor: '#4BC0C0',
        borderRadius: 4,
        borderSkipped: false,
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          display: false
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
        x: {
          title: {
            display: true,
            text: 'Regional'
          }
        },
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

  const ctxBarArea = document.getElementById('chart-bars-area').getContext('2d');

  new Chart(ctxBarArea, {
    type: 'bar',
    data: {
      labels: areaLabels,
      datasets: [{
        label: 'Harga Terbanyak',
        data: hargaValuesArea,
        backgroundColor: '#4BC0C0',
        borderRadius: 4,
        borderSkipped: false,
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: {
          display: false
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
        x: {
          title: {
            display: true,
            text: 'Regional'
          }
        },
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
  const selector = document.getElementById('hje-selector');
  if (selector) {
    selector.addEventListener('change', function () {
      const value = this.value;

      const chartRegional = document.getElementById('chartRegional');
      const chartArea = document.getElementById('chartArea');

      if (value === 'nasional') {
        chartRegional.classList.remove('d-none');
        chartArea.classList.add('d-none');
      } else {
        chartRegional.classList.add('d-none');
        chartArea.classList.remove('d-none');
      }
    });
  } else {
    console.warn('Dropdown HJE tidak ditemukan!');
  }
</script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const mainSelector = document.getElementById('hje-selector');
    const regionalDropdown = document.getElementById('regional-dropdown-container');

    if (mainSelector && regionalDropdown) {
      mainSelector.addEventListener('change', function () {
        if (this.value === 'regional') {
          regionalDropdown.classList.remove('d-none');
        } else {
          regionalDropdown.classList.add('d-none');
        }
      });
    } else {
      console.warn('Selector tidak ditemukan.');
    }
  });
</script>

<?= $this->endSection() ?>

