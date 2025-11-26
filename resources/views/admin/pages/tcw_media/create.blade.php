@extends('layout.new_app')
@section('title', 'Create A Real')

@push('styles')
<style>
    .create-reel-container {
        max-width: 1000px;
        margin: auto;
        background-color: #fff;
        border-radius: 1.5rem; /* حواف دائرية أكثر */
        padding: 2rem;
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
        background-color: #F9F8F4; /* لون بيج فاتح */
        padding: 0.75rem 1rem;
        border-radius: 0.75rem;
        text-align: center;
        margin-bottom: 2rem;
        font-size: 0.875rem;
        color: #4a5568;
    }
    .create-reel-form {
        display: grid;
        grid-template-columns: 40% 1fr; /* تقسيم 40% للجزء الأيسر والباقي للأيمن */
        gap: 2.5rem;
    }
    .form-group { margin-bottom: 1.5rem; }
    .form-group:last-child { margin-bottom: 0; }
    .form-group label {
        display: block;
        font-weight: 600; /* خط أعرض قليلاً */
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
        transition: border-color 0.2s ease;
    }
    .form-control.caption-textarea:focus {
        outline: none;
        border-color: #B7924F;
        box-shadow: 0 0 0 1px #B7924F;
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
    .privacy-icon-wrapper .icon { color: #718096; }
    .privacy-info span { font-weight: 500; }
    
    .form-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
        margin-top: 2rem;
    }
    .btn-action {
        padding: 0.8rem;
        border-radius: 999px; /* Pill shape */
        font-weight: 600;
        text-align: center;
        transition: all 0.2s ease;
    }
    .btn-cancel {
        background-color: #fff;
        border: 1.5px solid #e2e8f0;
        color: #4a5568;
    }
    .btn-cancel:hover { background-color: #f7fafc; }
    .btn-post {
        background-color: #1a202c;
        border: 1.5px solid #1a202c;
        color: #fff;
    }
    .btn-post:hover { background-color: #2d3748; }

    .video-dropzone {
        width: 100%;
        height: 100%;
        background-color: #f7fafc;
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
    .upload-icon .icon { color: #718096; width: 28px; height: 28px; }
    .dropzone-label h4 { margin: 0 0 0.5rem; font-weight: 600; color: #B7924F; font-size: 1.125rem; }
    .dropzone-label p { color: #a0aec0; margin: 0; font-size: 0.875rem; }
    .video-preview { position: absolute; top:0; left:0; width:100%; height:100%; object-fit:contain; display: none; background-color: #000; }
</style>
@endpush

@section('content')
<div class="create-reel-container">
    <div class="create-reel-header">
        <i data-lucide="clapperboard"></i>
        <span>Create A Real</span>
    </div>

    <div class="info-banner">
        Create a Reel and earn 500 points! 🥳
    </div>

    <form action="{{ route('tcw-media.store', app()->getLocale()) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="create-reel-form">
            <!-- Left Column -->
            <div class="form-column-left">
                <div class="form-group">
                    <label for="caption">Reel Details</label>
                    <textarea name="caption" id="caption" class="form-control caption-textarea" placeholder="Describe your Reel..">{{ old('caption') }}</textarea>
                </div>
                
                

                <div class="form-actions">
                    <a href="{{ route('tcw-media.index', app()->getLocale()) }}" class="btn-action btn-cancel">Cancel</a>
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