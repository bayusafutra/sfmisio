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
            <a class="nav-link active bg-gradient-dark text-white" href="<?= route_to('list_outlet') ?>">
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
              <h6 class="text-white text-capitalize mb-0">List Outlet</h6>
              <form class="d-flex" role="search">
                <input 
                  name="search"
                  type="search" 
                  placeholder="Search..." 
                  aria-label="Search"
                  class="form-control form-control-sm ms-2"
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
                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">WSP Class</th>
                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
                    <th class="text-secondary opacity-7"></th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>
                      <div class="d-flex px-2 py-1">
                        <div>
                          <img src="../assets/img/outlet-logo.png" class="avatar avatar-sm me-3 border-radius-lg" alt="user1">
                        </div>
                        <div class="d-flex flex-column justify-content-center">
                          <p class="text-xs font-weight-bold mb-0">300017098</p>
                        </div>
                      </div>
                    </td>
                    <td class="align-left text-left text-sm">
                      <div class="d-flex px-2 py-1">
                        <div class="d-flex flex-column justify-content-center">
                          <h6 class="mb-0 text-sm">Outlet 1</h6>
                          <p class="text-xs text-secondary mb-0">Region 4 || Surabaya</p>
                        </div>
                      </div>
                    </td>
                    <td>
                      <p class="text-xs font-weight-bold mb-0">WD 12</p>
                    </td>
                    <td class="align-middle text-center text-sm">
                        <span class="badge badge-sm bg-gradient-secondary">Non-active</span>
                    </td>
                    <td class="align-middle">
                      <a href="javascript:;" class="border border-secondary rounded px-3 py-2 text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Edit user">
                        Edit
                      </a>
                    </td>
                  </tr>
                  <tr>
                    <td>
                      <div class="d-flex px-2 py-1">
                        <div>
                          <img src="../assets/img/outlet-logo.png" class="avatar avatar-sm me-3 border-radius-lg" alt="user1">
                        </div>
                        <div class="d-flex flex-column justify-content-center">
                          <p class="text-xs font-weight-bold mb-0">300017098</p>
                        </div>
                      </div>
                    </td>
                    <td class="align-left text-left text-sm">
                      <div class="d-flex px-2 py-1">
                        <div class="d-flex flex-column justify-content-center">
                          <h6 class="mb-0 text-sm">Outlet 1</h6>
                          <p class="text-xs text-secondary mb-0">Region 4 || Surabaya</p>
                        </div>
                      </div>
                    </td>
                    <td>
                      <p class="text-xs font-weight-bold mb-0">WD 12</p>
                    </td>
                    <td class="align-middle text-center text-sm">
                        <span class="badge badge-sm bg-gradient-success">Active</span>
                    </td>
                    <td class="align-middle">
                      <a href="javascript:;" class="border border-secondary rounded px-3 py-2 text-secondary font-weight-bold text-xs" data-toggle="tooltip" data-original-title="Edit user">
                        Edit
                      </a>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
<?= $this->endSection() ?>