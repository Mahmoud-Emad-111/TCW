@extends(auth()->user()->type == 'admin' ? 'layout.new_app' : 'layout.instructor')
@section('title', 'Create a Reel')

@push('styles')
<style>
    .create-reel-page { background-color: #F9FAFB; padding: 2rem; }
    
    .page-header { /* ... (styles from index page) ... */ }

    .create-reel-container {
        max-width: 1100px;
        margin: 1rem auto;
        background-color: #fff;
        border-radius: 1.5rem;
        padding: 2.5rem;
        box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);
    }
    .create-reel-header {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1rem;
        font-size: 1.25rem;
        font-weight: 600;
        color: #1a202c;
    }
    .info-banner {
        background-color: #F9F8F4;
        padding: 0.75rem 1rem;
        border-radius: 0.75rem;
        text-align: center;
        margin-bottom: 2.5rem;
        font-size: 0.875rem;
        color: #4a5568;
    }
    .create-reel-form {
        display: grid;
        grid-template-columns: 40% 1fr;
        gap: 2.5rem;
    }
    .form-group { margin-bottom: 2rem; }
    .form-group:last-child { margin-bottom: 0; }
    .form-group label {
        display: block;
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: #1a202c;
        font-size: 1rem;
    }
    .form-control.caption-textarea {
        width: 100%;
        padding: 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        resize: none;
        height: 150px;
        font-size: 0.9rem;
    }
    .privacy-option {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        border-radius: 0.75rem;
        margin-bottom: 1rem;
        cursor: pointer;
        background-color: #fff;
        border: 1px solid #e2e8f0;
    }
    .privacy-info { display: flex; align-items: center; gap: 1rem; }
    .privacy-icon-wrapper {
        width: 40px;
        height: 40px;
        background-color: #F9F8F4;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .privacy-info span { font-weight: 500; }
    
    .form-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-top: 2.5rem;
    }
    .btn-action { padding: 0.8rem; border-radius: 999px; font-weight: 600; text-align: center; cursor: pointer; transition: all 0.2s ease; }
    .btn-cancel { background: #fff; border: 1.5px solid #e2e8f0; color: #4a5568; }
    .btn-post { background-color: #1a202c; border: 1.5px solid #1a202c; color: #fff; }

    .video-dropzone {
        width: 100%;
        height: 100%;
        background-color: #fcfcfc;
        border: 2px dashed #f1f5f9;
        border-radius: 1.5rem;
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        position: relative;
        overflow: hidden;
        min-height: 500px;
    }
    .video-input { position: absolute; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
    .upload-icon {
        width: 60px; height: 60px;
        background-color: #e2e8f0;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        margin: 0 auto 1.5rem;
    }
    .dropzone-label h4 { margin: 0 0 0.5rem; font-weight: 600; color: #B7924F; font-size: 1.125rem; }
    .dropzone-label p { color: #a0aec0; margin: 0; font-size: 0.875rem; }
    .video-preview { position: absolute; top:0; left:0; width:100%; height:100%; object-fit:contain; display: none; background-color: #000; }
</style>
@endpush

@section('content')
<div class="page-search-bar">
    <i data-lucide="search"></i>
    <input type="text" placeholder="Search...">
</div>

<div class="create-reel-page">


    <div class="create-reel-container">
        <div class="create-reel-header">
            <i data-lucide="clapperboard"></i>
            <span>Create A Real</span>
        </div>

        <div class="info-banner">
            Create a Reel and earn 500 points! 🥳
        </div>

        @php
            $storeRoute = auth()->user()->type == 'admin' 
                ? route('tcw-media.store', app()->getLocale()) 
                : route('instructor.tcw-media.store', app()->getLocale());
            $cancelRoute = auth()->user()->type == 'admin'
                ? route('tcw-media.index', app()->getLocale())
                : route('instructor.tcw-media.index', app()->getLocale());
        @endphp

        <form action="{{ $storeRoute }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="create-reel-form">
                <!-- Left Column -->
                <div class="form-column-left">
                    <div class="form-group">
                        <label for="caption">Reel Details</label>
                        <textarea name="caption" id="caption" class="form-control caption-textarea" placeholder="Describe your Reel..">{{ old('caption') }}</textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Who can see it</label>
                        <div class="privacy-option">
                            <div class="privacy-info">
                                <div class="privacy-icon-wrapper"><i data-lucide="users" class="icon"></i></div>
                                <span>Friends</span>
                            </div>
                            <i data-lucide="chevron-right"></i>
                        </div>
                        <div class="privacy-option">
                            <div class="privacy-info">
                                <div class="privacy-icon-wrapper"><i data-lucide="at-sign" class="icon"></i></div>
                                <span>Mention</span>
                            </div>
                            <i data-lucide="chevron-right"></i>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ $cancelRoute }}" class="btn-action btn-cancel">Cancel</a>
                        <button type="submit" class="btn-action btn-post">Post reel</button>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="form-column-right">
                    <div class="video-dropzone">
                        <input type="file" name="video" id="video-upload" class="video-input" accept="video/*" required>
                        <label for="video-upload" class="dropzone-label">
                            <div class="upload-icon">
                                <i data-lucide="video" class="icon"></i>
                            </div>
                            <h4>Add the video here</h4>
                            <p>Or drag and drop.</p>
                        </label>
                        <video id="video-preview" class="video-preview" controls></video>
                    </div>
                     @error('video')
                        <div class="text-danger mt-2">{{ $message }}</div>
                     @enderror
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const videoUpload = document.getElementById('video-upload');
    const videoPreview = document.getElementById('video-preview');
    const dropzoneLabel = document.querySelector('.dropzone-label');
    
    if (videoUpload) {
        videoUpload.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file && dropzoneLabel && videoPreview) {
                videoPreview.src = URL.createObjectURL(file);
                videoPreview.style.display = 'block';
                dropzoneLabel.style.display = 'none';
            }
        });
    }
});
</script>
@endpush