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
            <a class="nav-link active bg-gradient-dark text-white" href="<?= route_to('index_dashboard') ?>">
            <i class="material-symbols-rounded opacity-5">dashboard</i>
            <span class="nav-link-text ms-1">Dashboard</span>
            </a>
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
    <div class="container-fluid py-2">
      <div class="row">
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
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
              <p class="mb-0 text-sm"><span class="text-success font-weight-bolder">(value) </span>(keterangan)</p>
            </div>
          </div>

          <div class="card mt-4">
            <div class="card-body">
              <h6 class="mb-0">HJE by Regional</h6>
              <p class="text-sm">(<span class="font-weight-bolder">All Regional</span>) Harga terbanyak</p>
              <div class="pe-2">
                <div class="chart">
                  <canvas id="chart-bars" class="chart-canvas" height="170"></canvas>
                </div>
              </div>
              <hr class="dark horizontal">
              <div class="d-flex">
                <i class="material-symbols-rounded text-sm my-auto me-1">schedule</i>
                <p class="mb-0 text-sm">(last updated/keterangan lain)</p>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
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
              <p class="mb-0 text-sm"><span class="text-success font-weight-bolder">(value) </span>(keterangan)</p>
            </div>
          </div>

          <div class="card mt-4">
            <div class="card-body">
              <h6 class="mb-0">HJE by Brand</h6>
              <p class="text-sm">(<span class="font-weight-bolder">All Regional</span>) Harga terbanyak</p>
              <div class="pe-2">
                <div class="chart">
                  <canvas id="chart-line-tasks" class="chart-canvas" height="170"></canvas>
                </div>
              </div>
              <hr class="dark horizontal">
              <div class="d-flex">
                <i class="material-symbols-rounded text-sm my-auto me-1">schedule</i>
                <p class="mb-0 text-sm">(last updated/keterangan lain)</p>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-header p-2 ps-3">
              <div class="d-flex justify-content-between">
                <div class="w-100">
                  <h6 class="mb-0">HJE Nasional</h6>
                  <p class="text-sm">Harga terbanyak</p>
                  <div class="chart">
                    <canvas id="chart-line" class="chart-canvas" height="320"></canvas>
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
      </div>

      <div class="row">
        <!-- ... kode berikutnya ... -->
      </div>
    </div>


<?= $this->endSection() ?>

