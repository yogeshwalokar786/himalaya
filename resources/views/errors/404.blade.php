@extends('layouts.app')

@section('title', '404 Page Not Found — Himalaya Infra Projects')
@section('meta_description', 'The requested page could not be found on Himalaya Infra Projects.')

@section('content')
  <section class="error-404-section">
    <div class="container error-404-inner">
      <span class="section-pill">
        <span class="pill-dot" aria-hidden="true"></span>
        ERROR 404 &middot; NAGPUR
      </span>

      <div class="error-404-code" aria-hidden="true">4<span class="text-gold">0</span>4</div>

      <h1>This Page Could Not Be Found.</h1>
      <p>
        The page or development you are looking for may have been moved, renamed, or is temporarily unavailable.
      </p>

      <div class="error-404-actions">
        <a href="{{ route('home') }}" class="btn btn-gold">Back to Home &rarr;</a>
        <a href="{{ route('projects') }}" class="btn btn-outline-light">Explore Projects</a>
        <a href="{{ route('contact') }}" class="btn btn-outline-light">Contact Us</a>
      </div>
    </div>
  </section>
@endsection
