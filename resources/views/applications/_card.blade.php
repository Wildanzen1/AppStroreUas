<div class="col">
    <a href="{{ route('applications.show', $app->slug) }}" class="app-card-link" aria-label="View details for {{ $app->name }}">
        <div class="card h-100 app-card p-2">
            <div class="card-body d-flex flex-column">
                <div class="d-flex align-items-center gap-3 mb-3">
                    @if($app->cover_image)
                        <img src="{{ asset('storage/'.$app->cover_image) }}" alt="{{ $app->name }}"
                             class="rounded-3 flex-shrink-0 object-fit-cover" style="width:52px;height:52px;">
                    @else
                        <div class="os-icon-box tone-{{ $tone($app->category->name ?? '') }}">
                            <i class="bi bi-box"></i>
                        </div>
                    @endif
                    <div style="min-width:0;">
                        <h5 class="card-title mb-0 fw-bold text-truncate">{{ $app->name }}</h5>
                        <span class="os-tag mt-1 d-inline-block">{{ $app->category->name ?? 'Other' }}</span>
                    </div>
                </div>
                <p class="card-text small flex-grow-1 mb-3">{{ $app->short_description }}</p>
                <div class="d-flex justify-content-between align-items-center pt-3 card-footer-line mt-auto">
                    <div class="d-flex align-items-center gap-3 small text-muted-custom">
                        <span><i class="bi bi-download me-1"></i>{{ number_format($app->downloads_count) }}</span>
                        @php($avgRating = $app->relationLoaded('reviews') ? $app->reviews->avg('rating') : null)
                        @if($avgRating)
                            <span class="os-rating"><i class="bi bi-star-fill me-1"></i>{{ number_format($avgRating, 1) }}</span>
                        @endif
                    </div>
                    <span class="small text-accent fw-semibold">Open <i class="bi bi-arrow-right ms-1"></i></span>
                </div>
            </div>
        </div>
    </a>
</div>
