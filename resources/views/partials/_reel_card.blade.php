@forelse($reels as $reel)
<div class="reel-card">
    {{-- ======================================================= --}}
    {{-- ==================  تم التصحيح هنا  ================== --}}
    {{-- ======================================================= --}}

    {{-- We removed the 'poster' attribute. The browser will now --}}
    {{-- automatically show the first frame of the video. --}}
    <video class="reel-video" muted loop playsinline preload="metadata">
        <source src="{{ $reel->video_url }}" type="video/mp4">
        Your browser does not support the video tag.
    </video>

    {{-- ======================================================= --}}

    <div class="overlay"></div>
    <div class="views-count">
        <i data-lucide="play"></i>
        <span>{{ $reel->views_count }}</span>
    </div>
</div>
@empty
    {{-- This part is only shown if the initial page load has no reels --}}
@endforelse