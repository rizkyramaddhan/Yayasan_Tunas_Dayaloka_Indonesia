<div class="col-lg-4 col-md-6 mb-4 gallery-item" data-aos="fade-up" data-aos-delay="{{ $delay ?? 0 }}">
    <div class="card gallery-card h-100 border-0 shadow-sm d-flex flex-column">
        <div class="gallery-image-wrapper">
            <img src="{{ $image }}" alt="{{ $title }}" class="card-img-top gallery-image">
            <div class="gallery-overlay">
                <div class="gallery-overlay-content">
                    <i class="fas fa-search-plus fa-2x text-white"></i>
                </div>
            </div>
        </div>
        <div class="card-body p-4 d-flex flex-column flex-grow-1">
            <div class="d-flex align-items-center mb-2">
                <span class="badge bg-accent text-white me-2">{{ $category }}</span>
                <small class="text-muted">{{ $date }}</small>
            </div>
            <h5 class="card-title fw-bold mb-3">{{ $title }}</h5>
            <p class="card-text text-muted mb-3">{{ $description }}</p>
            <div class="d-flex justify-content-between align-items-center mt-auto">
                <a href="{{ $link }}" class="btn btn-outline-accent btn-sm">
                    <i class="fas fa-eye me-1"></i>Lihat Detail
                </a>
                <div class="gallery-meta">
                    <small class="text-muted">
                        <i class="fas fa-map-marker-alt me-1"></i>{{ $location }}
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
