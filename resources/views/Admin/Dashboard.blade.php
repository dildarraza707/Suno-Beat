@extends('Admin.sidebar')

@section('maincontant')
 <!-- Content wrapper -->
<div class="content-wrapper">
  <!-- Content -->
  <div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">

      <!-- Welcome / Congratulations Card -->
      <div class="col-lg-8 mb-4 order-0">
        <div class="card">
          <div class="d-flex align-items-end row">
            <div class="col-sm-7">
              <div class="card-body">
                <h5 class="card-title text-primary">🎵 Congratulations John!</h5>
                <p class="mb-4">
                  You have uploaded <span class="fw-bold">12 new songs</span> this week. Check your music stats below.
                </p>
                <a href="javascript:;" class="btn btn-sm btn-outline-primary">View Music Library</a>
              </div>
            </div>
            <div class="col-sm-5 text-center text-sm-left">
              <div class="card-body pb-0 px-0 px-md-4">
                <img
                  src="Admin/img/illustrations/music-note-light.png"
                  height="140"
                  alt="Music Illustration"
                  data-app-dark-img="Admin/img/illustrations/music-note-dark.png"
                  data-app-light-img="Admin/img/illustrations/music-note-light.png"
                />
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Music Stats Cards -->
      <div class="col-lg-4 col-md-4 order-1">
        <div class="row">

          <!-- Total Songs -->
          <div class="col-lg-6 col-md-12 col-6 mb-4">
            <div class="card">
              <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                  <div class="avatar flex-shrink-0">
                    <i class="bx bx-music text-primary" style="font-size:28px;"></i>
                  </div>
                </div>
                <span class="fw-semibold d-block mb-1">Total Songs</span>
                <h3 class="card-title mb-2">128</h3>
                <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> +12%</small>
              </div>
            </div>
          </div>

          <!-- Total Albums -->
          <div class="col-lg-6 col-md-12 col-6 mb-4">
            <div class="card">
              <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                  <div class="avatar flex-shrink-0">
                    <i class="bx bx-album text-success" style="font-size:28px;"></i>
                  </div>
                </div>
                <span class="fw-semibold d-block mb-1">Total Albums</span>
                <h3 class="card-title mb-2">24</h3>
                <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> +8%</small>
              </div>
            </div>
          </div>

        </div>
      </div>

      <!-- Total Plays & Revenue Chart -->
      <div class="col-12 col-lg-8 order-2 mb-4">
        <div class="card">
          <div class="row row-bordered g-0">
            <div class="col-md-8">
              <h5 class="card-header m-0 me-2 pb-3">Total Plays</h5>
              <div id="totalPlaysChart" class="px-2"></div>
            </div>
            <div class="col-md-4">
              <div class="card-body">
                <div class="text-center">
                  <div class="dropdown">
                    <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" id="yearReportId" data-bs-toggle="dropdown">
                      2025
                    </button>
                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="yearReportId">
                      <a class="dropdown-item" href="javascript:void(0);">2024</a>
                      <a class="dropdown-item" href="javascript:void(0);">2023</a>
                    </div>
                  </div>
                </div>
                <div id="revenueChart"></div>
                <div class="text-center fw-semibold pt-3 mb-2">Music Revenue Growth: 65%</div>

                <div class="d-flex px-xxl-4 px-lg-2 p-4 gap-xxl-3 gap-lg-1 gap-3 justify-content-between">
                  <div class="d-flex">
                    <div class="me-2">
                      <span class="badge bg-label-primary p-2"><i class="bx bx-dollar text-primary"></i></span>
                    </div>
                    <div class="d-flex flex-column">
                      <small>2025</small>
                      <h6 class="mb-0">$52.5k</h6>
                    </div>
                  </div>
                  <div class="d-flex">
                    <div class="me-2">
                      <span class="badge bg-label-info p-2"><i class="bx bx-wallet text-info"></i></span>
                    </div>
                    <div class="d-flex flex-column">
                      <small>2024</small>
                      <h6 class="mb-0">$41.2k</h6>
                    </div>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Recent Music Transactions -->
      <div class="col-12 col-md-8 col-lg-4 order-3 order-md-2">
        <div class="row">

          <!-- Purchased Songs -->
          <div class="col-6 mb-4">
            <div class="card">
              <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                  <div class="avatar flex-shrink-0">
                    <i class="bx bx-cart text-warning" style="font-size:28px;"></i>
                  </div>
                </div>
                <span class="d-block mb-1">Purchased Songs</span>
                <h3 class="card-title text-nowrap mb-2">56</h3>
                <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> +22%</small>
              </div>
            </div>
          </div>

          <!-- Streamed Songs -->
          <div class="col-6 mb-4">
            <div class="card">
              <div class="card-body">
                <div class="card-title d-flex align-items-start justify-content-between">
                  <div class="avatar flex-shrink-0">
                    <i class="bx bx-headphone text-danger" style="font-size:28px;"></i>
                  </div>
                </div>
                <span class="fw-semibold d-block mb-1">Streamed Songs</span>
                <h3 class="card-title mb-2">8,457</h3>
                <small class="text-success fw-semibold"><i class="bx bx-up-arrow-alt"></i> +35%</small>
              </div>
            </div>
          </div>

          <!-- Latest Music Transactions -->
          <div class="col-12 mb-4">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title mb-3">Recent Music Transactions</h5>
                <ul class="p-0 m-0">
                  <li class="d-flex mb-4 pb-1">
                    <div class="avatar flex-shrink-0 me-3">
                      <i class="bx bx-music text-primary" style="font-size:24px;"></i>
                    </div>
                    <div class="d-flex w-100 justify-content-between align-items-center">
                      <div>
                        <small class="text-muted d-block mb-1">Song Purchase</small>
                        <h6 class="mb-0">“Melody One”</h6>
                      </div>
                      <div>
                        <h6 class="mb-0">+ $5.99</h6>
                      </div>
                    </div>
                  </li>
                  <li class="d-flex mb-4 pb-1">
                    <div class="avatar flex-shrink-0 me-3">
                      <i class="bx bx-album text-success" style="font-size:24px;"></i>
                    </div>
                    <div class="d-flex w-100 justify-content-between align-items-center">
                      <div>
                        <small class="text-muted d-block mb-1">Album Purchase</small>
                        <h6 class="mb-0">“Hits 2025”</h6>
                      </div>
                      <div>
                        <h6 class="mb-0">+ $12.99</h6>
                      </div>
                    </div>
                  </li>
                  <li class="d-flex">
                    <div class="avatar flex-shrink-0 me-3">
                      <i class="bx bx-headphone text-warning" style="font-size:24px;"></i>
                    </div>
                    <div class="d-flex w-100 justify-content-between align-items-center">
                      <div>
                        <small class="text-muted d-block mb-1">Streaming</small>
                        <h6 class="mb-0">“Chill Beats”</h6>
                      </div>
                      <div>
                        <h6 class="mb-0">+ 1,200 plays</h6>
                      </div>
                    </div>
                  </li>
                </ul>
              </div>
            </div>
          </div>

        </div>
      </div>

      <!-- Orders, Income & Transactions -->
      <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
          <div class="card-header d-flex align-items-center justify-content-between pb-0">
            <div class="card-title mb-0">
              <h5 class="m-0 me-2">Music Orders</h5>
              <small class="text-muted">12.5k Songs Sold</small>
            </div>
          </div>
          <div class="card-body">
            <ul class="p-0 m-0">
              <li class="d-flex mb-4 pb-1">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-music"></i></span>
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <h6 class="mb-0">“Melody One”</h6>
                    <small class="text-muted">Song Sale</small>
                  </div>
                  <div class="user-progress">
                    <small class="fw-semibold">2.1k</small>
                  </div>
                </div>
              </li>
              <li class="d-flex mb-4 pb-1">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded bg-label-success"><i class="bx bx-album"></i></span>
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <h6 class="mb-0">“Hits 2025”</h6>
                    <small class="text-muted">Album Sale</small>
                  </div>
                  <div class="user-progress">
                    <small class="fw-semibold">850</small>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
          <div class="card-header">
            <ul class="nav nav-pills" role="tablist">
              <li class="nav-item">
                <button
                  type="button"
                  class="nav-link active"
                  role="tab"
                  data-bs-toggle="tab"
                  data-bs-target="#navs-tabs-line-card-income"
                  aria-controls="navs-tabs-line-card-income"
                  aria-selected="true"
                >
                  Income
                </button>
              </li>
              <li class="nav-item">
                <button type="button" class="nav-link" role="tab">Expenses</button>
              </li>
              <li class="nav-item">
                <button type="button" class="nav-link" role="tab">Profit</button>
              </li>
            </ul>
          </div>
          <div class="card-body px-0">
            <div class="tab-content p-0">
              <div class="tab-pane fade show active" id="navs-tabs-line-card-income" role="tabpanel">
                <div class="d-flex p-4 pt-3">
                  <div class="avatar flex-shrink-0 me-3">
                    <img src="Admin/img/icons/unicons/wallet.png" alt="Wallet" />
                  </div>
                  <div>
                    <small class="text-muted d-block">Total Music Balance</small>
                    <div class="d-flex align-items-center">
                      <h6 class="mb-0 me-1">$4,590</h6>
                      <small class="text-success fw-semibold">
                        <i class="bx bx-chevron-up"></i>
                        42.9%
                      </small>
                    </div>
                  </div>
                </div>
                <div id="incomeChart"></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
          <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="card-title m-0 me-2">Transactions</h5>
          </div>
          <div class="card-body">
            <ul class="p-0 m-0">
              <li class="d-flex mb-4 pb-1">
                <div class="avatar flex-shrink-0 me-3">
                  <i class="bx bx-music text-primary" style="font-size:28px;"></i>
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <small class="text-muted d-block mb-1">Song Purchase</small>
                    <h6 class="mb-0">“Melody One”</h6>
                  </div>
                  <div class="user-progress d-flex align-items-center gap-1">
                    <h6 class="mb-0">+ $5.99</h6>
                  </div>
                </div>
              </li>
              <li class="d-flex mb-4 pb-1">
                <div class="avatar flex-shrink-0 me-3">
                  <i class="bx bx-album text-success" style="font-size:28px;"></i>
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <small class="text-muted d-block mb-1">Album Purchase</small>
                    <h6 class="mb-0">“Hits 2025”</h6>
                  </div>
                  <div class="user-progress d-flex align-items-center gap-1">
                    <h6 class="mb-0">+ $12.99</h6>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

@endsection