<div class="directors-grid">
  @forelse ($directors as $director)
    <a href="{{ route('directors', ['director' => $director->slug]) }}" class="director-card reveal" aria-label="{{ $director->name }} — {{ $director->role }}">
      <div class="director-portrait">
        <img
          src="{{ asset($director->image ?: 'assets/no-image.svg') }}"
          alt="{{ $director->name }} — {{ $director->role }}, Himalaya Infra Projects"
          loading="lazy"
        />
        @if ($director->badge)
          <span class="director-badge">{{ $director->badge }}</span>
        @endif
      </div>
      <div class="director-info">
        <span class="director-role">{{ $director->role }}</span>
        <h3 class="director-name">{{ $director->name }}</h3>
        @if ($director->credentials)
          <p class="director-credentials">{{ $director->credentials }}</p>
        @endif
        @if ($director->short_bio)
          <p class="director-bio">{{ $director->short_bio }}</p>
        @endif
      </div>
    </a>
  @empty
    <p style="color: #6b7280;">Leadership profiles will be updated soon.</p>
  @endforelse
</div>
