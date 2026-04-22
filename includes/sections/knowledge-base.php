<section class="container py-14 py-md-16">
  <div class="row gx-lg-8 gx-xl-12 gy-6 px-xl-5">
    
    <!-- Card 1 - Getting Started -->
    <div class="col-lg-4 px-3">
      <div class="card border-0 shadow-lg rounded-4 h-100 transition-all hover-shadow-lg" style="transition: transform 0.3s ease, box-shadow 0.3s ease;">
        <div class="card-body p-1">
          <div class="d-flex flex-row align-items-start">
            <div class="flex-shrink-0 me-4" style="flex: 0 0 40%;">
              <img src="<?php echo asset_url('img/photos/about22.jpg'); ?>" alt="Getting Started" class="rounded-3 w-100" style="height: auto; object-fit: cover;" />
            </div>
            <div class="flex-grow-1" style="flex: 0 0 60%;">
              <h4 class="mb-3">Getting Started</h4>
              <p class="mb-3 text-muted">Step-by-step guides for new users.</p>
              <a href="#" class="more hover text-primary fw-semibold text-decoration-none">Read Articles →</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!--/column -->
    
    <!-- Card 2 - Video Tutorials -->
    <div class="col-lg-4 px-3">
      <div class="card border-0 shadow-lg rounded-4 h-100 transition-all hover-shadow-lg" style="transition: transform 0.3s ease, box-shadow 0.3s ease;">
        <div class="card-body p-1">
          <div class="d-flex flex-row align-items-start">
            <div class="flex-shrink-0 me-4" style="flex: 0 0 40%;">
              <img src="<?php echo asset_url('img/avatars/te12@2x.jpg'); ?>" alt="Video Tutorials" class="rounded-3 w-100" style="height: auto; object-fit: cover;" />
            </div>
            <div class="flex-grow-1" style="flex: 0 0 60%;">
              <h4 class="mb-3">Video Tutorials</h4>
              <p class="mb-3 text-muted">Watch and learn at your own pace.</p>
              <a href="#" class="more hover text-primary fw-semibold text-decoration-none">Watch Now →</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!--/column -->
    
    <!-- Card 3 - Tips & Best Practices -->
    <div class="col-lg-4 px-3">
      <div class="card border-0 shadow-lg rounded-4 h-100 transition-all hover-shadow-lg" style="transition: transform 0.3s ease, box-shadow 0.3s ease;">
        <div class="card-body p-1">
          <div class="d-flex flex-row align-items-start">
            <div class="flex-shrink-0 me-4" style="flex: 0 0 40%;">
              <img src="<?php echo asset_url('img/photos/pp17.jpg'); ?>" alt="Tips & Best Practices" class="rounded-3 w-100" style="height: auto; object-fit: cover;" />
            </div>
            <div class="flex-grow-1" style="flex: 0 0 60%;">
              <h4 class="mb-3">Tips & Best Practices</h4>
              <p class="mb-3 text-muted">Maximize Clibase for your business.</p>
              <a href="#" class="more hover text-primary fw-semibold text-decoration-none">Explore Tips →</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!--/column -->
    
  </div>
  <!--/.row -->
</section>
<!-- /section -->

<style>
/* Hover effects for cards */
.hover-shadow-lg:hover {
  transform: translateY(-8px);
  box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
}

.more:hover {
  text-decoration: underline !important;
}

/* Ensure images maintain aspect ratio */
.card-body img {
  aspect-ratio: 1 / 1;
  object-fit: cover;
}
</style>