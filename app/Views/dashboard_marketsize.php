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
            <!-- <li class="nav-item">
              <a class="nav-link text-dark" href="<?= route_to('index_dashboard') ?>">
                Overview
              </a>
            </li> -->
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
            <li class="nav-item">
              <a class="nav-link text-dark" href="<?= route_to('dashboard_marketsize') ?>">
                Report Market Size
              </a>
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
        <a class="nav-link text-dark" href="<?= route_to('index_marketsize') ?>">
        <i class="material-symbols-rounded opacity-5">table_view</i>
        <span class="nav-link-text ms-1">Survey Market Size</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link text-dark" href="<?= route_to('segmentasi_harga') ?>">
        <i class="material-symbols-rounded opacity-5">table_view</i>
        <span class="nav-link-text ms-1">Segmentasi Harga</span>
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
  <form method="GET" action="" id="filterForm">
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

    <div class="row">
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
                    <h6 class="mb-0">Data Market Size</h6>
                    <p class="text-sm">Nasional</p>
                    <div class="table">
                      <?php if ($tableMode === 'nasional') : ?>
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kategori</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Jumlah</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php foreach ($dataTable as $row) : 
                                        $persentase = ($totalGlobal > 0) ? ($row->total_per_kategori / $totalGlobal) * 100 : 0;
                                    ?>
                                        <tr>
                                            <td class="align-middle text-center text-sm">
                                                <p class="text-xs font-weight-bold mb-0"><?= esc($row->kategori) ?></p>
                                            </td>
                                            <td class="align-middle text-center text-sm">
                                                <p class="text-xs font-weight-bold mb-0"><?= esc($row->total_per_kategori) ?></p>
                                            </td>
                                            <td class="align-middle text-center text-sm">
                                                <p class="text-xs font-weight-bold mb-0"><?= number_format($persentase, 2) ?>%</p>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tr>
                            </tbody>
                        </table>
                      <?php elseif ($tableMode === 'regional') : ?>
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Area</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kategori</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Jumlah</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php foreach ($dataTable as $row) : 
                                        $persentase = ($totalGlobal > 0) ? ($row->total_per_kategori / $totalGlobal) * 100 : 0;
                                    ?>
                                        <tr>
                                            <td class="align-middle text-center text-sm">
                                                <p class="text-xs font-weight-bold mb-0"><?= esc($row->area) ?></p>
                                            </td>
                                            <td class="align-middle text-center text-sm">
                                                <p class="text-xs font-weight-bold mb-0"><?= esc($row->kategori) ?></p>
                                            </td>
                                            <td class="align-middle text-center text-sm">
                                                <p class="text-xs font-weight-bold mb-0"><?= esc($row->total_per_kategori) ?></p>
                                            </td>
                                            <td class="align-middle text-center text-sm">
                                                <p class="text-xs font-weight-bold mb-0"><?= number_format($persentase, 2) ?>%</p>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tr>
                            </tbody>
                        </table>
                      <?php elseif ($tableMode === 'area') : ?>
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Rayon</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kategori</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Jumlah</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php foreach ($dataTable as $row) : 
                                        $persentase = ($totalGlobal > 0) ? ($row->total_per_kategori / $totalGlobal) * 100 : 0;
                                    ?>
                                        <tr>
                                            <td class="align-middle text-center text-sm">
                                                <p class="text-xs font-weight-bold mb-0"><?= esc($row->rayon) ?></p>
                                            </td>
                                            <td class="align-middle text-center text-sm">
                                                <p class="text-xs font-weight-bold mb-0"><?= esc($row->kategori) ?></p>
                                            </td>
                                            <td class="align-middle text-center text-sm">
                                                <p class="text-xs font-weight-bold mb-0"><?= esc($row->total_per_kategori) ?></p>
                                            </td>
                                            <td class="align-middle text-center text-sm">
                                                <p class="text-xs font-weight-bold mb-0"><?= number_format($persentase, 2) ?>%</p>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tr>
                            </tbody>
                        </table>
                      <?php endif; ?>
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

                  <h6 class="mb-0">Grafik Market Size</h6>

                  <div class="d-flex gap-2 align-items-center mb-3">
                    <!-- REGIONAL -->
                    <select class="form-select form-select-sm" 
                            id="regional-selector" 
                            name="regional_selector" 
                            style="width: auto;">
                        <option disabled <?= empty($regionalFilter) ? 'selected' : '' ?>>Pilih Regional</option>
                        <option value="All" <?= ($regionalFilter == 'All') ? 'selected' : '' ?>>All</option>
                        <option value="1" <?= ($regionalFilter == '1') ? 'selected' : '' ?>>Reg 1</option>
                        <option value="2" <?= ($regionalFilter == '2') ? 'selected' : '' ?>>Reg 2</option>
                        <option value="3" <?= ($regionalFilter == '3') ? 'selected' : '' ?>>Reg 3</option>
                        <option value="4" <?= ($regionalFilter == '4') ? 'selected' : '' ?>>Reg 4</option>
                        <option value="5" <?= ($regionalFilter == '5') ? 'selected' : '' ?>>Reg 5</option>
                        <option value="6" <?= ($regionalFilter == '6') ? 'selected' : '' ?>>Reg 6</option>
                    </select>

                    <!-- AREA (muncul kalau regional dipilih) -->
                    <?php if (!empty($regionalFilter) && $regionalFilter !== 'All'): ?>
                        <select class="form-select form-select-sm" 
                                id="area-selector" 
                                name="area_selector" 
                                style="width: auto;">
                            <option value="All" <?= ($areaFilter == 'All') ? 'selected' : '' ?>>All</option>
                            <?php foreach ($areas as $a): ?>
                                <option value="<?= esc($a->nama) ?>" <?= ($areaFilter == $a->nama) ? 'selected' : '' ?>>
                                    <?= esc($a->nama) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php endif; ?>
                </div>
                </div>

              <p class="text-sm">Nasional</p>
              <div class="chart">
                <canvas id="chart-pie" class="chart-pie" height="467"></canvas>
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
  </form>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('chart-pie').getContext('2d');

    const data = {
        labels: [
            <?php foreach ($dataTable as $row): ?>
                "<?= esc($row->kategori) ?>",
            <?php endforeach; ?>
        ],
        datasets: [{
            data: [
                <?php foreach ($dataTable as $row): ?>
                    <?= $row->total_per_kategori ?>,
                <?php endforeach; ?>
            ],
            backgroundColor: [
                '#FF6384', '#36A2EB', '#FFCE56',
                '#4BC0C0', '#9966FF', '#FF9F40'
            ],
            borderWidth: 1
        }]
    };

    new Chart(ctx, {
        type: 'pie',
        data: data,
        options: {
            maintainAspectRatio: false,
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let total = <?= $totalGlobal ?>;
                            let value = context.raw;
                            let percentage = total > 0 ? ((value / total) * 100).toFixed(2) : 0;
                            return context.label + ': ' + value + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });
</script>

<script>
  $(document).ready(function () {
    // Inisialisasi Select2
    $('#filter_kategori').select2({
      placeholder: "-- Kategori --",
      allowClear: true,
      width: '100%'
    });

    $('#filter_brand').select2({
      placeholder: "-- Brand --",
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

    $('#regional-selector, #area-selector').on('change', function () {
        $('#filterForm').submit();
    });
  });
</script>
<?= $this->endSection() ?>