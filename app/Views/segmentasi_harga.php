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
        <a class="nav-link active bg-gradient-dark text-white" href="<?= route_to('segmentasi_harga') ?>">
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
    <div class="row">
      <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center px-3">
                <h6 class="text-white text-capitalize mb-0">Rank Segmentasi Harga By HJE</h6>
                <form class="d-flex align-items-center" role="search" method="get">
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
                    value="<?= esc($search ?? '') ?>"
                    class="form-control form-control-sm"
                    style="max-width: 200px; 
                            color: white; 
                            background-color: transparent;
                            border: 1px solid white; 
                            border-radius: 0.5rem;
                            height: 38px;">
                </form>
                </div>
            </div>

            <div class="modal fade" id="templateFilter" tabindex="-1" aria-labelledby="templateFilterLabel" aria-hidden="true">
                <div class="modal-dialog">
                <form method="get" action="">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="templateModalLabel">Filter</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                        <div class="form-group">
                            <select name="kategori_brand" id="kategori_brand" class="form-select border border-secondary rounded px-3 py-2">
                            <option disabled selected value="" <?= empty($kategori_brand) ? 'selected' : '' ?>>-- Pilih Kategori --</option>
                            <option value="All" <?= $kategori_brand === 'All' ? 'selected' : '' ?>>All</option>
                            <option value="SKM HT" <?= $kategori_brand === 'SKM HT' ? 'selected' : '' ?>>SKM HT</option>
                            <option value="SKM LT" <?= $kategori_brand === 'SKM LT' ? 'selected' : '' ?>>SKM LT</option>
                            <option value="SKT" <?= $kategori_brand === 'SKT' ? 'selected' : '' ?>>SKT</option>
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

            <div class="card-body px-0 pb-2">
                <div class="table-responsive p-0">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10 text-center">Rank</th>
                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10">Brand</th>
                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10 text-center">Jenis Produk</th>
                                <th class="text-uppercase text-secondary text-xs font-weight-bolder opacity-10 text-center">Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($harga_per_kategori as $kategori => $brands): ?>
                                <?php $rowspan = count($brands); ?>
                                <?php foreach ($brands as $index => $row): ?>
                                <tr>
                                    <?php if ($index === 0): ?>
                                        <td 
                                            class="text-xs font-weight-bold mb-0 text-center" 
                                            style="font-size:1.2rem; vertical-align: middle;" 
                                            rowspan="<?= $rowspan ?>"
                                        >
                                            <?= $kategori ?>
                                        </td>
                                    <?php endif; ?>
                                    <td class="text-xs font-weight-bold mb-0"><?= esc($row['brand']) ?></td>
                                    <td class="text-xs font-weight-bold mb-0 text-center"><?= esc($row['jenis_produk']) ?></td>
                                    <td class="text-xs font-weight-bold mb-0 text-center"><?= number_format($row['harga'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
      </div>
    </div>
</div>
<?= $this->endSection() ?>