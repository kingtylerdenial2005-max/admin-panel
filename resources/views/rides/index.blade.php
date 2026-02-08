@extends('layouts.app')

@section('content')
<div class="rides-container">
    <div class="rides-header">
        <h1>Explore Our Rides</h1>
        <p>Experience unforgettable adventures with our premium rides</p>
    </div>

    @if($rides->isEmpty())
        <div class="no-rides">
            <p>No rides available at the moment. Please check back soon!</p>
        </div>
    @else
        <div class="rides-grid">
            @foreach($rides as $ride)
                <div class="ride-card">
                    @if($ride->image)
                        <div class="ride-image-wrapper">
                            <img 
                                src="{{ asset('images/rides/' . $ride->image) }}" 
                                alt="{{ $ride->title }}"
                                class="ride-image"
                                loading="lazy"
                            >
                        </div>
                    @endif

                    <div class="ride-content">
                        <h2 class="ride-title">{{ $ride->title }}</h2>
                        
                        <p class="ride-description">{{ Str::limit($ride->description, 150) }}</p>

                        <div class="ride-price">
                            <span class="price-label">Price:</span>
                            <span class="price-amount">${{ number_format($ride->price, 2) }}</span>
                        </div>

                        @if($ride->video)
                            <div class="ride-video-wrapper">
                                @php
                                    $videoUrl = $ride->video;
                                    $isYoutube = preg_match('%(?:youtube\.com/watch\?v=|youtu\.be/|youtube\.com/embed/)([a-zA-Z0-9_-]+)%', $videoUrl, $matches);
                                    $youtubeId = $isYoutube ? $matches[1] : null;
                                    $isLocalVideo = str_ends_with($videoUrl, '.mp4');
                                @endphp

                                @if($youtubeId)
                                    <iframe 
                                        class="ride-video"
                                        src="https://www.youtube.com/embed/{{ $youtubeId }}"
                                        allowfullscreen
                                        loading="lazy"
                                    ></iframe>
                                @elseif($isLocalVideo)
                                    <video class="ride-video" controls>
                                        <source src="{{ asset('images/rides/' . $videoUrl) }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

<style>
    :root {
        --primary-color: #6366f1;
        --primary-dark: #4f46e5;
        --border-color: #e5e7eb;
        --text-dark: #1f2937;
        --text-light: #6b7280;
        --bg-light: #f9fafb;
        --card-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        --card-shadow-hover: 0 10px 15px rgba(0, 0, 0, 0.15);
    }

    .rides-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
    }

    .rides-header {
        text-align: center;
        margin-bottom: 50px;
    }

    .rides-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        color: var(--text-dark);
        margin: 0 0 10px 0;
        letter-spacing: -0.025em;
    }

    .rides-header p {
        font-size: 1.1rem;
        color: var(--text-light);
        margin: 0;
    }

    .rides-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 30px;
    }

    .ride-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: var(--card-shadow);
        transition: box-shadow 0.3s ease, transform 0.3s ease;
        border: 1px solid var(--border-color);
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .ride-card:hover {
        box-shadow: var(--card-shadow-hover);
        transform: translateY(-4px);
    }

    .ride-image-wrapper {
        width: 100%;
        height: 200px;
        overflow: hidden;
        background-color: var(--bg-light);
    }

    .ride-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .ride-card:hover .ride-image {
        transform: scale(1.05);
    }

    .ride-content {
        padding: 24px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .ride-title {
        font-size: 1.35rem;
        font-weight: 600;
        color: var(--text-dark);
        margin: 0 0 12px 0;
        line-height: 1.3;
    }

    .ride-description {
        font-size: 0.95rem;
        color: var(--text-light);
        line-height: 1.5;
        margin: 0 0 16px 0;
        flex-grow: 1;
    }

    .ride-price {
        display: flex;
        align-items: baseline;
        gap: 8px;
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--border-color);
    }

    .price-label {
        font-size: 0.875rem;
        color: var(--text-light);
        font-weight: 500;
    }

    .price-amount {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--primary-color);
    }

    .ride-video-wrapper {
        width: 100%;
        aspect-ratio: 16 / 9;
        margin-top: auto;
    }

    .ride-video {
        width: 100%;
        height: 100%;
        border-radius: 8px;
    }

    .no-rides {
        text-align: center;
        padding: 60px 20px;
        font-size: 1.1rem;
        color: var(--text-light);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .rides-container {
            padding: 30px 16px;
        }

        .rides-header h1 {
            font-size: 2rem;
        }

        .rides-grid {
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }

        .ride-image-wrapper {
            height: 160px;
        }

        .ride-content {
            padding: 16px;
        }

        .ride-title {
            font-size: 1.1rem;
        }

        .price-amount {
            font-size: 1.5rem;
        }
    }

    @media (max-width: 480px) {
        .rides-container {
            padding: 20px 12px;
        }

        .rides-header h1 {
            font-size: 1.5rem;
        }

        .rides-header p {
            font-size: 1rem;
        }

        .rides-grid {
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .ride-image-wrapper {
            height: 150px;
        }

        .ride-content {
            padding: 14px;
        }

        .ride-title {
            font-size: 1rem;
        }

        .ride-description {
            font-size: 0.9rem;
            margin-bottom: 12px;
        }

        .price-amount {
            font-size: 1.25rem;
        }
    }
</style>
@endsection
