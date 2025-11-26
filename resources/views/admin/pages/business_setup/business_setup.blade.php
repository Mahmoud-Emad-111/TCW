@extends('layout.new_app')
@section('title', 'Settings')

@push('styles')
<style>
    .settings-page { background-color: #F9FAFB; padding: 2rem; }
    .page-title { font-size: 2rem; font-weight: 700; color: #1a202c; margin-bottom: 2rem; }
    .settings-layout { display: grid; grid-template-columns: 320px 1fr; gap: 2rem; align-items: start; }
    

   /* =============================================== */
    /* ===      RE-DESIGNED CONTENT & FORM STYLES    === */
    /* =============================================== */
    .settings-content .card {
        background-color: #fff;
        border-radius: 1.25rem;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 12px rgba(0,0,0,0.04);
        padding: 2.5rem; /* Increased padding */
        margin-bottom: 2rem;
    }
    .content-header {
        margin-bottom: 2rem;
    }
    .content-header h2 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1a202c;
    }
    .form-section-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1a202c;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .form-group { margin-bottom: 1.5rem; }
    .form-group label {
        display: none; /* Labels are hidden as per the new design */
    }
    .form-control {
        width: 100%;
        border-radius: 0.75rem;
        padding: 1rem 1.25rem;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
        font-size: 0.9rem;
    }
    .form-control::placeholder { color: #94a3b8; }
    .form-control:focus {
        background-color: #fff;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 1px var(--primary-color);
    }
    .input-with-icon { position: relative; }
    .input-with-icon .icon { position: absolute; left: 1.25rem; top: 50%; transform: translateY(-50%); color: #94a3b8; }
    .input-with-icon .form-control { padding-left: 3rem; }
    
    .btn-save {
        background-color: #1a202c;
        color: #fff;
        border: none;
        padding: 0.8rem 2.5rem;
        border-radius: 99px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    .btn-save:hover {
        background-color: #334155;
    }
</style>
@endpush

@section('content')
<div class="settings-page">
    <h1 class="page-title">Setting</h1>

    <div class="settings-layout">
        <!-- LEFT SIDEBAR -->
        @include('admin.components.settings._sidebar')

        <!-- RIGHT CONTENT -->
            <main class="settings-content">
            @if($activeTab == 'tcw_data')
                {{-- TCW Data Form --}}
                <form action="{{ route('settings.update', app()->getLocale()) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card">
                        <div class="content-header">
                            <h2>Tcw Data</h2>
                        </div>
                        
                        <h3 class="form-section-title">About Platform</h3>
                        <div class="form-group">
                            <input type="text" name="config[business_settings][business_name]" class="form-control" placeholder="Platform name" value="{{ $data['business_name'] ?? '' }}">
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <input type="tel" name="config[business_settings][business_phone]" class="form-control" placeholder="+980 385 6532" value="{{ $data['business_phone'] ?? '' }}">
                            </div>
                            <div class="col-md-6 form-group">
                                <input type="tel" name="config[business_settings][business_phone_2]" class="form-control" placeholder="+758 6987 265" value="{{ $data['business_phone_2'] ?? '' }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <input type="email" name="config[business_settings][platform_email]" class="form-control" placeholder="info@tcw.com" value="{{ $data['platform_email'] ?? '' }}">
                        </div>
                        <div class="form-group">
                            <textarea name="config[business_settings][footer_text]" class="form-control" rows="4" placeholder="Join now to get personalized Programme recommendations from TCW's exclusive learning catalog!">{{ $data['footer_text'] ?? '' }}</textarea>
                        </div>
                        <div class="text-end">
                            <button type="submit" class="btn-save">Save</button>
                        </div>
                    </div>
                </form>

                {{-- Social Media Form --}}
                <form action="{{ route('settings.update', app()->getLocale()) }}" method="POST">
                    @csrf
                     <div class="card">
                        <h3 class="form-section-title">Social Media Accounts</h3>
                        <div class="form-group input-with-icon"><i data-lucide="facebook" class="icon"></i><input type="url" name="config[social_media][facebook]" class="form-control" placeholder="Facebook Account" value="{{ $data['facebook'] ?? '' }}"></div>
                        <div class="form-group input-with-icon"><i data-lucide="instagram" class="icon"></i><input type="url" name="config[social_media][instagram]" class="form-control" placeholder="Instagram Account" value="{{ $data['instagram'] ?? '' }}"></div>
                        <div class="form-group input-with-icon"><i data-lucide="send" class="icon"></i><input type="url" name="config[social_media][snapchat]" class="form-control" placeholder="Snapchat Account" value="{{ $data['snapchat'] ?? '' }}"></div>
                        <div class="form-group input-with-icon"><i data-lucide="youtube" class="icon"></i><input type="url" name="config[social_media][tiktok]" class="form-control" placeholder="TikTok Account" value="{{ $data['tiktok'] ?? '' }}"></div>
                        <div class="text-end">
                            <button type="submit" class="btn-save">Save</button>
                        </div>
                    </div>
                </form>
                @elseif($activeTab == 'notification')
        @include('admin.components.settings._notification-settings')
        
    @elseif($activeTab == 'blogs')
        @include('admin.components.settings._blogs-content')
        @elseif($activeTab == 'points_rewards')
    @include('admin.components.settings._points-rewards-content')
    @elseif($activeTab == 'shop')
        @include('admin.components.settings._shop')
    @elseif($activeTab == 'faq')
        @include('admin.components.settings._faq-content')
     @elseif($activeTab == 'privacy_plans')
        @include('admin.components.settings._plans-content')
        @elseif($activeTab == 'chat_bot')
    @include('admin.components.settings._chat-bot-content')

    @else
                <div class="card">
                    <div class="content-header">
                        <h2>{{ ucfirst(str_replace('_', ' ', $activeTab)) }}</h2>
                    </div>
                    <p>Settings for this section will be displayed here.</p>
                </div>
            @endif
        </main>
    </div>
</div>
@endsection

