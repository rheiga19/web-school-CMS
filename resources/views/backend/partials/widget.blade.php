<div class="row">

    <!-- Welcome Card -->
    <div class="col-12 mb-4">
        <div class="card welcome-card">
            <div class="card-body d-flex align-items-center justify-content-between flex-wrap">

                <div>
                    <h3 class="mb-1 font-weight-bold">
                        Welcome back, {{ Auth::user()->name }}
                    </h3>
                    <p class="mb-0 welcome-desc">
                        Kelola seluruh konten dan pantau aktivitas sistem
                        <strong>Guna Cipta</strong> secara terpusat dan efisien.
                    </p>
                </div>

                <div class="welcome-icon">
                    <i class="fas fa-layer-group"></i>
                </div>

            </div>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card stat-card">
            <div class="stat-icon bg-primary-soft">
                <i class="fas fa-user-shield"></i>
            </div>
            <div class="stat-info">
                <span>Total Admin</span>
                <h4>{{ $totalAdmin ?? '-' }}</h4>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card stat-card">
            <div class="stat-icon bg-danger-soft">
                <i class="far fa-newspaper"></i>
            </div>
            <div class="stat-info">
                <span>Blog News</span>
                <h4>{{ $totalNews ?? '-' }}</h4>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card stat-card">
            <div class="stat-icon bg-warning-soft">
                <i class="far fa-calendar-alt"></i>
            </div>
            <div class="stat-info">
                <span>Event</span>
                <h4>{{ $totalEvents ?? '-' }}</h4>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card stat-card">
            <div class="stat-icon bg-success-soft">
                <i class="far fa-images"></i>
            </div>
            <div class="stat-info">
                <span>Gallery</span>
                <h4>{{ $totalGallery ?? '-' }}</h4>
            </div>
        </div>
    </div>

</div>
