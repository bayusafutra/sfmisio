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
        <a class="nav-link text-dark d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#dashboardMenu" role="button" aria-expanded="false" aria-controls="dashboardMenu">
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
        <a class="nav-link active bg-gradient-dark text-white" href="<?= route_to('index_hje') ?>">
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
  <div class="container-fluid py-2">
    <div class="d-flex">
      <div style="flex: 1.1">
        <div class="card h-100 me-2">
          <div class="card-body">
            <label class="form-label">Template Excel</label>
            <a class="btn btn-sm mb-0 me-1 bg-gradient-dark" data-bs-toggle="modal" data-bs-target="#templateModal">Download</a>
          </div>
        </div>
      </div>
      <div style="flex: 3.4">
        <div class="card h-100">
          <div class="card-body">
            <label class="form-label">Upload Survey Retail</label>
            <form method="post" action="<?= route_to('import_template_hje') ?>" enctype="multipart/form-data">
              <?= csrf_field() ?>
              <div class="row align-items-center px-3">
                <div class="border border-secondary rounded py-2 col-10">
                  <input type="file" name="excel_file" accept=".xlsx" style="border:none; padding:0; width:auto;" required>
                </div>
                <div class="col-1">
                  <button type="submit" class="btn btn-success">Submit</button>
                </div>
              </div>
              <?php if (session()->getFlashdata('error')): ?>
                <label style="color: red;"><?= session()->getFlashdata('error') ?></label>
              <?php endif; ?>
            </form>
          </div>
        </div>
      </div>
      <div style="flex: 3.45">
        <div class="card h-100">
          <div class="card-body">
            <label class="form-label">Upload Suvey Grosir</label>
            <form method="post" action="<?= route_to('import_template_hje_grosir') ?>" enctype="multipart/form-data">
              <?= csrf_field() ?>
              <div class="row align-items-center px-3">
                <div class="border border-secondary rounded py-2 col-10">
                  <input type="file" name="excel_file_grosir" accept=".xlsx" style="border:none; padding:0; width:auto;" required>
                </div>
                <div class="col-1">
                  <button type="submit" class="btn btn-success">Submit</button>
                </div>
              </div>
              <?php if (session()->getFlashdata('error')): ?>
                <label style="color: red;"><?= session()->getFlashdata('error') ?></label>
              <?php endif; ?>
            </form>
          </div>
        </div>
      </div>
      <div style="flex: 3.45">
        <div class="card h-100">
          <div class="card-body">
            <label class="form-label">Upload Harga Bagi</label>
            <form method="post" action="<?= route_to('import_template_hje_hb') ?>" enctype="multipart/form-data">
              <?= csrf_field() ?>
              <div class="row align-items-center px-3">
                <div class="border border-secondary rounded py-2 col-10">
                  <input type="file" name="excel_file_hb" accept=".xlsx" style="border:none; padding:0; width:auto;" required>
                </div>
                <div class="col-1">
                  <button type="submit" class="btn btn-success">Submit</button>
                </div>
              </div>
              <?php if (session()->getFlashdata('error')): ?>
                <label style="color: red;"><?= session()->getFlashdata('error') ?></label>
              <?php endif; ?>
            </form>
          </div>
        </div>
      </div>
    </div>
    <?php if (!empty($message)): ?>
      <div class="alert alert-danger" role="alert" style="color: white; font-weight: bold;">
          <pre style="color: white; font-weight: bold; margin: 0; background: transparent; border: none;">
              <?= esc($message) ?>
          </pre>
      </div>
    <?php endif; ?>
  </div>

  <div class="modal fade" id="templateModal" tabindex="-1" aria-labelledby="templateModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form method="get" action="<?= route_to('export_template_hje') ?>">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="templateModalLabel">Template Survey</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="form-group">
                <select name="jenis_survey" id="jenis_survey" class="form-select border border-secondary rounded px-3 py-2" required>
                  <option disabled selected value="">-- Pilih Survey --</option>
                  <option value="Retail">Retail</option>
                  <option value="Grosir">Grosir</option>
                  <option value="HargaBagi">Harga Bagi</option>
                </select>
              </div>
            </div>
            <br>
            <div id="region-container">
              <div class="row">
                <div class="form-group">
                  <select name="regional" id="regional" class="form-select border border-secondary rounded px-3 py-2" required>
                    <option disabled selected value="">-- Pilih Region --</option>
                    <option value="1">Region 1</option>
                    <option value="2">Region 2</option>
                    <option value="3">Region 3</option>
                    <option value="4">Region 4</option>
                    <option value="5">Region 5</option>
                    <option value="6">Region 6</option>
                  </select>
                </div>
              </div>
              <br>
            </div>
            <div id="area-container">
              <div class="row">
                <div class="form-group">
                  <select name="area" id="area" class="form-select border border-secondary rounded px-3 py-2" required>
                    <option disabled selected value="">-- Pilih Area --</option>
                  </select>
                </div>
              </div>
              <br>
            </div>
            <div id="week-container">
              <div class="row">
                <div class="form-group input-group input-group-outline">
                  <label class="form-label">Week</label>
                  <input type="number" class="form-control" name="week" id="week" required>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success">Ok</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <div class="modal fade" id="templateFilter" tabindex="-1" aria-labelledby="templateFilterLabel" aria-hidden="true">
    <div class="modal-dialog">
      <form method="get" action="">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="templateModalLabel">Jenis Survey</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="form-group">
                <select name="jenis_survey" id="jenis_survey" class="form-select border border-secondary rounded px-3 py-2">
                  <option disabled selected value="" <?= empty($jenis_survey) ? 'selected' : '' ?>>-- Pilih Jenis Survey --</option>
                  <option value="All" <?= $jenis_survey === 'All' ? 'selected' : '' ?>>All</option>
                  <option value="Retail" <?= $jenis_survey === 'Retail' ? 'selected' : '' ?>>Retail</option>
                  <option value="Grosir" <?= $jenis_survey === 'Grosir' ? 'selected' : '' ?>>Grosir</option>
                  <option value="hargabagi" <?= $jenis_survey === 'hargabagi' ? 'selected' : '' ?>>Harga Bagi</option>
                </select>
              </div>
            </div>
            <br>
            <div class="row">
              <div class="form-group">
                <label>Periode</label>
                <div class="d-flex align-items-center">
                  <input type="date" name="date_from" class="form-control me-2 border border-secondary rounded px-3 py-2" value="<?= esc($date_from ?? '') ?>">
                  <span class="mx-1">-</span>
                  <input type="date" name="date_to" class="form-control ms-2 border border-secondary rounded px-3 py-2" value="<?= esc($date_to ?? '') ?>">
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success">Ok</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <div class="container-fluid py-2">
    <div class="row">
      <div class="col-12">
        <div class="card my-4">
          <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
            <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center px-3">
              <h6 class="text-white text-capitalize mb-0">Hasil Survey HJE</h6>

              <form class="d-flex align-items-center" role="search" method="get">
                <a href="<?= route_to('export_hasil_survey') 
                            . '?search=' . urlencode($search ?? '') 
                            . '&jenis_survey=' . urlencode($jenis_survey ?? '') 
                            . '&date_from=' . urlencode($date_from ?? '') 
                            . '&date_to=' . urlencode($date_to ?? '') ?>"
                  class="text-white me-3" 
                  style="font-size: 1.4rem;" 
                  title="Export to Excel">
                  <i class="fas fa-file-excel"></i>
                </a>
                <a href="#" 
                  data-bs-toggle="modal" 
                  data-bs-target="#templateFilter" 
                  class="text-white me-3" 
                  style="font-size: 1.4rem;" 
                  title="Filter">
                  <i class="fas fa-filter"></i>
                </a>
                <input 
                  name="search"
                  type="search" 
                  placeholder="Search..." 
                  aria-label="Search"
                  value="<?= esc($search ?? '') ?>"
                  class="form-control form-control-sm"
                  style="max-width: 200px; 
                        color: white; 
                        border: 1px solid white; 
                        box-shadow: none;
                        border-radius: 0.5rem;">
              </form>
            </div>
          </div>
          <div class="card-body px-0 pb-2">
            <div class="table-responsive p-0">
              <table class="table align-items-center mb-0">
                <thead>
                  <tr>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kode</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Outlet</th>
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Brand</th>
                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Price</th>
                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Week</th>
                    <!-- <th class="text-secondary opacity-7"></th> -->
                  </tr>
                </thead>
                <?php if ($isEmpty): ?>
                    <div class="alert alert-warning text-center my-4" role="alert">
                        Tidak ada data pada periode dan jenis survey yang dipilih.
                    </div>
                <?php else: ?>
                  <tbody>
                    <?php if (!empty($data)): ?>
                      <?php foreach ($data as $row): ?>
                        <tr>
                          <td>
                            <div class="d-flex px-2 py-1">
                              <div>
                                <img src="../assets/img/outlet-logo.png" class="avatar avatar-sm me-3 border-radius-lg" alt="user1">
                              </div>
                              <div class="d-flex flex-column justify-content-center">
                                <p class="text-xs font-weight-bold mb-0"><?= esc($row['outlet_id']) ?></p>
                              </div>
                            </div>
                          </td>
                          <td class="align-left text-left text-sm">
                            <div class="d-flex px-2 py-1">
                              <div class="d-flex flex-column justify-content-center">
                                <h6 class="mb-0 text-sm"><?= esc($row['nama']) ?></h6>
                                <p class="text-xs text-secondary mb-0">Regional <?= esc($row['regional']) ?> || <?= esc($row['area']) ?></p>
                              </div>
                            </div>
                          </td>
                          <td>
                            <p class="text-xs font-weight-bold mb-0"><?= esc($row['brand']) ?></p>
                          </td>
                          <td class="align-middle text-center text-sm">
                            <p class="text-xs font-weight-bold mb-0"><?= esc($row['harga']) ?></p>
                          </td>
                          <td class="align-middle text-center">
                            <span class="text-secondary text-xs font-weight-bold"><?= esc($row['week']) ?> (<?= esc($row['tahun']) ?>)</span>
                          </td>
                          <!-- <td class="align-middle">
                            <a href="javascript:;" class="border border-secondary rounded px-3 py-2 text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Edit user">
                              Edit
                            </a>
                          </td> -->
                        </tr>
                      <?php endforeach; ?>
                      <?php else: ?>
                        <tr><td colspan="5">Tidak ada data.</td></tr>
                    <?php endif; ?>
                  </tbody>
                <?php endif; ?>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php if ($totalPages > 1): ?>
      <nav>
        <ul class="pagination">
          <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => max(1, $page - 1)])) ?>" aria-label="Previous">
              &laquo;
            </a>
          </li>

          <?php
          $start = max(1, $page - 1);
          $end = min($totalPages, $page + 1);

          if ($page == 1) {
            $end = min($totalPages, 3);
          }

          if ($page == $totalPages) {
            $start = max(1, $totalPages - 2);
          }

          for ($i = $start; $i <= $end; $i++): ?>
            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
              <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>">
                <?= $i ?>
              </a>
            </li>
          <?php endfor; ?>

          <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
            <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => min($totalPages, $page + 1)])) ?>" aria-label="Next">
              &raquo;
            </a>
          </li>
        </ul>
      </nav>
    <?php endif; ?>
  </div>

  <div class="card shadow-sm mb-3">
    <div class="card-header bg-primary text-white">
      <h6 class="mb-0">MEKANISME SURVEY HJE SOB by AREA :</h6>
    </div>
    <div class="card-body">
      <p style="font-size: 13px;"><b>1. Brand Survey</b>  Sesuai SOB masing2 Regional yang sudah ditentukan + SOB Brand lokal yang ditentukan masing2 regional</p>
      <p style="font-size: 13px;"><b>2. Jumlah Outlet Survey</b>  RETAIL : 20 Outlet per Rayon,  GROSIR : 20 Outlet per Area</p>
      <p style="font-size: 13px;"><b>3. Jenis Outlet Survey</b> Random Outlet Cover : WSP - non WSP, all Outlet Retail di jalan Utama (kelas 1)</p>
      <p style="font-size: 13px;"><i>List Outlet Survey ditentukan & tidak merubah list outlet selama periode survey per Cy</i></p>
      <p style="font-size: 13px;"><b>4. Interval Outlet</b> (jarak outlet survey), jika berdekatan jarak 5 outlet, jika berjauhan jarak 3 outlet</p>
      <p style="font-size: 13px;"><b>5. Satuan</b>  RETAIL : Pack,  GROSIR : Ball</p>
      <p style="font-size: 13px;"><b>6. PIC</b> level Supervisor (ASSpV)</p>
      <p style="font-size: 13px;"><b>7. Periode Survey</b> Start Survey : Cy.11 W.1 (tgl 7-11)</p>
      <p style="font-size: 13px;"><i>Deadline disumbit ke HO: Cy.11 W.2 (14 Oktober 2024)</i></p>
      <br>
      <p style="font-size: 13px;"><i><b>Next Survey :</b></i></p>
      <p style="font-size: 13px;"><i>Per Cycle ( minggu ke-4 akhir cycle)</i></p>
      <p style="font-size: 13px;"><i> Sumbit Rekap Data Survey Regional di W1 cycle berikutnya di hari Rabu</i></p>
    </div>
  </div>
  
  <script>
    const areaData = <?= json_encode($areaData ?? []) ?>;
  </script>

  <script>
    document.getElementById('regional').addEventListener('change', function () {
      const selectedRegion = this.value;
      const areaSelect = document.getElementById('area');

      areaSelect.innerHTML = '<option disabled selected value="">-- Pilih Area --</option>';

      if (areaData[selectedRegion]) {
        areaData[selectedRegion].forEach(function (area) {
          const option = document.createElement('option');
          option.value = area;
          option.text = area;
          areaSelect.appendChild(option);
        });
      }
    });
  </script>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const jenisSurvey = document.getElementById('jenis_survey');
      const regionContainer = document.getElementById('region-container');
      const areaContainer = document.getElementById('area-container');
      const weekContainer = document.getElementById('week-container');

      const regionalSelect = document.getElementById('regional');
      const areaSelect = document.getElementById('area');
      const weekInput = document.getElementById('week');

      function toggleFields() {
        const selected = jenisSurvey.value;

        if (selected === '') {
          regionContainer.style.display = 'none';
          areaContainer.style.display = 'none';
          weekContainer.style.display = 'none';

          regionalSelect.removeAttribute('required');
          areaSelect.removeAttribute('required');
          weekInput.removeAttribute('required');
        }
        else if (selected === 'Grosir') {
          regionContainer.style.display = 'block';
          areaContainer.style.display = 'block';
          weekContainer.style.display = 'block';

          regionalSelect.setAttribute('required', 'required');
          areaSelect.removeAttribute('required', 'required');
          weekInput.setAttribute('required', 'required');
        }
        else if (selected === 'Retail') {
          regionContainer.style.display = 'block';
          areaContainer.style.display = 'block';
          weekContainer.style.display = 'block';

          regionalSelect.setAttribute('required', 'required');
          areaSelect.setAttribute('required', 'required');
          weekInput.setAttribute('required', 'required');
        }
        else if (selected === 'HargaBagi') {
          regionContainer.style.display = 'block';
          areaContainer.style.display = 'none';
          weekContainer.style.display = 'block';

          regionalSelect.setAttribute('required', 'required');
          areaSelect.setAttribute('required');
          weekInput.setAttribute('required', 'required');
        }
      }

      toggleFields();

      jenisSurvey.addEventListener('change', toggleFields);
    });
  </script>

<?= $this->endSection() ?>


