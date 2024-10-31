<div class="row">
    <!-- Total Admin Card -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-primary">
                <i class="far fa-user"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Total Admin</h4>
                </div>
                <div class="card-body">
                    {{ $totalAdmin ?? '-'}}
                </div>
            </div>
        </div>
    </div>

    <!-- Blog News Card -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-danger">
                <i class="far fa-newspaper"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Blog News</h4>
                </div>
                <div class="card-body">
                    {{ $totalNews ?? '-' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Event Card -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-warning">
                <i class="far fa-calendar"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Event</h4>
                </div>
                <div class="card-body">
                    {{ $totalEvents ?? '-' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Stats Card -->
    <div class="col-lg-3 col-md-6 col-sm-6 col-12">
        <div class="card card-statistic-1">
            <div class="card-icon bg-success">
                <i class="far fa-file"></i>
            </div>
            <div class="card-wrap">
                <div class="card-header">
                    <h4>Gallery</h4>
                </div>
                <div class="card-body">
                    {{ $totalGallery ?? '-' }}
                </div>
            </div>
        </div>
    </div>
</div>