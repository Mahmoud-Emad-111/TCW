@extends('layout.new_app')
@section('title', 'Settings')

@push('styles')
<style>
    /* ... (Your existing correct styles for settings page, sidebar, and general forms) ... */
    
    /* =============================================== */
    /* ===        RE-DESIGNED BLOGS SECTION        === */
    /* =============================================== */
    .blogs-content-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }
    .blogs-content-header .header-left {
        display: flex;
        align-items: center;
        gap: 2rem;
    }
    .blogs-content-header h2 {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1a202c;
    }
    .btn-new-blog {
        background-color: #fff;
        color: #1a202c;
        border: 1.5px solid #e2e8f0;
        padding: 0.6rem 1.2rem;
        border-radius: 99px;
        font-weight: 500;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .filter-tabs {
        display: flex;
        gap: 0.5rem;
        background-color: #f8fafc;
        border-radius: 99px;
        padding: 4px;
    }
    .filter-tabs a {
        text-decoration: none;
        color: #64748b;
        padding: 0.5rem 1.25rem;
        border-radius: 99px;
        font-weight: 500;
        font-size: 0.875rem;
    }
    .filter-tabs a.active {
        background-color: #fff;
        color: #1a202c;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .blogs-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }
   .blog-card {
        background-color: #f8fafc; /* Lighter background for the card */
        border: 1px solid transparent;
        border-radius: 1.25rem;
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
    }
    .blog-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }
    .status-badge {
        padding: 4px 10px;
        border-radius: 99px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .status-published { background-color: #dcfce7; color: #16a34a; }
    .status-paused { background-color: #fee2e2; color: #dc2626; }
    
    .card-actions { display: flex; align-items: center; gap: 0.75rem; }
    
    
    .action-btn {
        background: none;
        border: none;
        cursor: pointer;
        color: #94a3b8; /* Lighter icon color */
        padding: 0;
        display: flex;
        align-items: center;
    }
    .action-btn:hover {
        color: #1a202c; /* Darken on hover */
    }

    /* Dropdown container */
    .action-dropdown {
        position: relative;
    }
    
    /* The dropdown menu itself */
    .dropdown-menu {
        display: none; /* Hidden by default */
        position: absolute;
        right: 0;
        top: 100%;
        margin-top: 0.5rem;
        background: #fff;
        border-radius: 0.75rem;
        box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
        z-index: 10;
        width: 160px; /* Wider menu */
        overflow: hidden;
        border: 1px solid #f1f5f9;
        padding: 0.5rem 0; /* Padding top and bottom */
    }
    .action-dropdown.open .dropdown-menu {
        display: block; /* Show when .open class is added */
    }

    /* Dropdown items */
    .dropdown-menu a, .dropdown-menu button {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        width: 100%;
        padding: 0.75rem 1rem;
        text-align: left;
        background: none;
        border: none;
        cursor: pointer;
        font-size: 0.875rem;
        color: #334155;
        text-decoration: none;
    }
    .dropdown-menu a:hover, .dropdown-menu button:hover {
        background-color: #f8fafc;
    }
    .dropdown-menu .delete-btn {
        color: #dc2626; /* Red color for delete */
    }
    
    .blog-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }
    .status-badge {
        padding: 4px 10px;
        border-radius: 99px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .status-published { background-color: #dcfce7; color: #16a34a; }
    .status-paused { background-color: #fee2e2; color: #dc2626; }
    .card-actions {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    .action-btn {
        background: none;
        border: none;
        cursor: pointer;
        color: #94a3b8;
    }
    
  .blog-card-main {
        display: flex;
        gap: 1.5rem;
        align-items: center; /* Vertically center image and text */
        flex-grow: 1;
    }
    .blog-card-thumbnail img {
        width: 120px;
        height: 80px;
        object-fit: cover;
        border-radius: 0.75rem;
    }
    .blog-card-content { flex-grow: 1; }
    .blog-card-content h3 {
        font-size: 1.125rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #1e293b;
    }
    .blog-card-content p {
        color: #64748b;
        margin-bottom: 1rem;
        line-height: 1.6;
    }
    .blog-card-footer {
        font-size: 0.8rem;
        color: #94a3b8;
    }

    /* =============================================== */
    /* ===        CORRECTED PAGINATION STYLES      === */
    /* =============================================== */
    .pagination-container {
        display: flex;
        justify-content: center;
        padding-top: 3rem;
    }
    .pagination {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .page-item .page-link {
        text-decoration: none;
        color: var(--dark-color);
        font-weight: 500;
        font-size: 1rem;
        border: none;
        background: none;
        padding: 0;
    }
    .page-item.active .page-link {
        background-color: var(--primary-color);
        color: #fff;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        font-weight: 600;
    }
    /* Hide the "Prev" and "Next" text labels, and the dots */
    .page-item:first-child, .page-item:last-child, .page-item.disabled {
        display: none;
    }
     /* =============================================== */
/* ===    CORRECTED RE-DESIGNED SLIDE-IN PANEL   === */
/* =============================================== */
.slide-in-panel {
    position: fixed; top: 0; right: 0; bottom: 0; left: 0; z-index: 1050;
    visibility: hidden; transition: visibility 0s linear 0.3s;
}
.slide-in-panel.is-open { visibility: visible; transition-delay: 0s; }

.panel-overlay {
    position: absolute; width: 100%; height: 100%;
    background: rgba(0,0,0,0.5); opacity: 0;
    transition: opacity 0.3s ease-in-out;
}
.slide-in-panel.is-open .panel-overlay { opacity: 1; }

.panel-content {
    position: absolute; top: 0; right: 0; width: 100%; max-width: 480px;
    height: 100%; background: #fff;
    box-shadow: -5px 0 15px rgba(0,0,0,0.1);
    transform: translateX(100%); transition: transform 0.3s ease-in-out;
    /* تغيير: إزالة خصائص Flex من هنا */
}
.slide-in-panel.is-open .panel-content { transform: translateX(0); }

/* تغيير: نقل خصائص Flex إلى الفورم نفسه */
#shopForm {
    display: flex;
    flex-direction: column;
    height: 100%; /* اجعل الفورم يأخذ الارتفاع الكامل */
}

.panel-header {
    padding: 1.5rem;
    border-bottom: 1px solid #f1f5f9;
    /* لا حاجة لتغيير هنا */
}
.panel-header h2 { font-size: 1.5rem; font-weight: 600; margin: 0; }
.close-panel-btn { background: none; border: none; cursor: pointer; padding: 0.5rem; line-height: 1; color: #94a3b8; }
.close-panel-btn:hover { color: #1a202c; }

.panel-body {
    flex-grow: 1; /* <-- الآن هذا السطر سيعمل لأن أباه المباشر (الفورم) هو flex container */
    padding: 1.5rem;
    overflow-y: auto; /* <-- وهذا سيجعل التمرير يعمل */
    background-color: #f8fafc;
}
.form-group { margin-bottom: 1.5rem; }
.form-group label { font-weight: 600; color: #1a202c; display: block; margin-bottom: 0.75rem; }
.form-control { width: 100%; border-radius: 0.75rem; padding: 0.8rem 1rem; border: 1px solid #e2e8f0; background-color: #fff; font-size: 0.9rem; }

.panel-footer {
    padding: 1.5rem;
    border-top: 1px solid #f1f5f9;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
    background-color: #fff;
    /* لا حاجة لتغيير هنا */
}
.footer-btn { padding: 0.8rem; border-radius: 99px; font-weight: 600; text-align: center; cursor: pointer; border: 1.5px solid transparent; }
.btn-cancel { background: #fff; border-color: #e2e8f0; color: #4a5568; }
.btn-save { background: #1a202c; border-color: #1a202c; color: #fff; }
    
.upload-box { border: 2px dashed #e2e8f0; border-radius: 0.75rem; padding: 2rem; text-align: center; cursor: pointer; transition: background-color 0.2s, border-color 0.2s; }
.upload-box:hover { background-color: #f1f5f9; border-color: #cbd5e0; }
.upload-box i { color: #94a3b8; margin-bottom: 0.5rem; width: 32px; height: 32px; }
    
</style>
@endpush

@section('content')
<div class="settings-page">
    <h1 class="page-title">Setting</h1>

    <div class="settings-layout">
        @include('admin.components.settings._sidebar')

        <main class="settings-content">
            @if($activeTab == 'blogs')
                <div class="blogs-content-header">
                    <div class="header-left">
                        <h2>Blogs</h2>
                        <div class="filter-tabs">
                            <a href="{{ route('settings.index', ['language' => app()->getLocale(), 'tab' => 'blogs']) }}" class="filter-btn {{ !request('status') ? 'active' : '' }}">All</a>
                            <a href="{{ route('settings.index', ['language' => app()->getLocale(), 'tab' => 'blogs', 'status' => 'published']) }}" class="filter-btn {{ request('status') == 'published' ? 'active' : '' }}">Published</a>
                            <a href="{{ route('settings.index', ['language' => app()->getLocale(), 'tab' => 'blogs', 'status' => 'paused']) }}" class="filter-btn {{ request('status') == 'paused' ? 'active' : '' }}">Paused</a>
                        </div>
                    </div>
<button id="newBlogBtn" class="btn-new-blog">
    <i data-lucide="plus"></i> New Blog
</button>
</div>

                <div class="blogs-grid">
    @forelse($blogs as $blog)
    <div class="blog-card">
        <div class="blog-card-main">
            <div class="blog-card-thumbnail">
                <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}">
            </div>
            <div class="blog-card-content">
                <div class="blog-card-header">
                    <span class="status-badge status-{{ $blog->status }}">{{ ucfirst($blog->status) }}</span>
                    <div class="card-actions">
                        <button class="action-btn"><i data-lucide="bookmark"></i></button>
                        
                        {{-- =============================================== --}}
                        {{-- ========== CORRECTED DROPDOWN HTML ========== --}}
                        {{-- =============================================== --}}
                        <div class="action-dropdown">
                            <button class="action-btn"><i data-lucide="more-horizontal"></i></button>
                            <div class="dropdown-menu">
                   <a href="#" class="edit-btn">
                        <i data-lucide="edit-2"></i>
                        <span>Edit</span>
                    </a>
<form action="{{ route('blogs.destroy', [app()->getLocale(), $blog->id]) }}" method="POST" onsubmit="return confirm('Are you sure?')" style="margin: 0;">
    @csrf
    @method('DELETE')
    <button type="submit" class="delete-btn">
        <i data-lucide="trash-2"></i>
        <span>Delete</span>
    </button>
</form>
                            </div>
                        </div>
                    </div>
                </div>
                <h3>{{ $blog->title }}</h3>
                <p>{{ Str::limit($blog->excerpt, 100) }}</p>
            </div>
        </div>
        <div class="blog-card-footer">
            <span>By: Ahmed Mohamed</span>
        </div>
    </div>
    @empty
    <p>No blogs found.</p>
    @endforelse
</div>

                <div class="pagination-container">
                    {{ $blogs->appends(request()->query())->links('vendor.pagination.custom') }}
                </div>
            @else
                {{-- Placeholder for other tabs --}}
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

<div id="blogPanel" class="slide-in-panel">
    <div class="panel-overlay"></div>
    <div class="panel-content">
        <form id="blogForm" action="#" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            
            <div class="panel-header">
                <h2 id="panelTitle">New Blog</h2>
            </div>

            <div class="panel-body">
                <div class="form-group">
                    <div class="upload-box" onclick="document.getElementById('cover_image_input').click();">
                        <i data-lucide="upload-cloud"></i>
                        <p>Upload Blog Cover</p>
                    </div>
                    <input type="file" name="cover_image" id="cover_image_input" class="d-none">
                </div>
                <div class="form-group">
                    <label for="creation_date">Creation date</label>
                    <div class="input-with-icon">
                        <i data-lucide="calendar" class="icon"></i>
                        <input type="date" name="creation_date" id="creation_date" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label for="title">Blog title</label>
                    <input type="text" name="title" id="title" class="form-control" placeholder="JSX and Rendering" required>
                </div>
                <div class="form-group">
                    <label for="status">Blog status</label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="published">Published</option>
                        <option value="paused">Paused</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="overview">Blog overview</label>
                    <textarea name="overview" id="overview" class="form-control" rows="5" placeholder="Lorem ipsum dolor sit amet..."></textarea>
                </div>
            </div>

            <div class="panel-footer">
                <button type="button" class="footer-btn btn-cancel">Cancel</button>
                <button type="submit" class="footer-btn btn-save" id="saveBtn">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const panel = document.getElementById('blogPanel');
    const newBlogBtn = document.querySelector('.btn-new-blog');
    const blogContentArea = document.querySelector('.settings-content');

    if (panel && newBlogBtn && blogContentArea) {
        const form = panel.querySelector('#blogForm');
        const title = panel.querySelector('#panelTitle');
        const methodInput = panel.querySelector('#formMethod');
        const saveBtn = panel.querySelector('#saveBtn');
        const closeBtns = panel.querySelectorAll('.close-panel-btn, .btn-cancel, .panel-overlay');

        const openPanel = (mode = 'create', data = null) => {
            if (mode === 'edit' && data) {
                title.textContent = 'Edit Blog';
                saveBtn.textContent = 'Save Changes';
                form.action = `/{{ app()->getLocale() }}/admin/blogs/${data.id}`;
                methodInput.value = 'PUT';
                // Populate form fields
                form.querySelector('[name="title"]').value = data.title;
                form.querySelector('[name="status"]').value = data.status;
                form.querySelector('[name="overview"]').value = data.excerpt;
            } else {
                title.textContent = 'New Blog';
                saveBtn.textContent = 'Save';
                form.action = `{{ route('blogs.store', app()->getLocale()) }}`;
                methodInput.value = 'POST';
                form.reset();
            }
            panel.classList.add('is-open');
        };
        const closePanel = () => panel.classList.remove('is-open');

        newBlogBtn.addEventListener('click', () => openPanel('create'));
        closeBtns.forEach(btn => btn.addEventListener('click', closePanel));

        // Use Event Delegation on the main content area
        blogContentArea.addEventListener('click', function(e) {
            const editButton = e.target.closest('.edit-btn');
            if (editButton) {
                e.preventDefault();
                const card = editButton.closest('.blog-card');
                if (card && card.dataset.blog) {
                    const blogData = JSON.parse(card.dataset.blog);
                    openPanel('edit', blogData);
                }
            }
            // Add similar logic for delete buttons if needed
        });
    }

    // --- Dropdown Logic (reusable) ---
    document.addEventListener('click', function(e) {
        const actionBtn = e.target.closest('.action-btn');
        if (actionBtn) {
            e.stopPropagation();
            const dropdown = actionBtn.closest('.action-dropdown');
            dropdown.classList.toggle('open');
            // Close others
            document.querySelectorAll('.action-dropdown.open').forEach(openDd => {
                if (openDd !== dropdown) openDd.classList.remove('open');
            });
        } else if (!e.target.closest('.action-dropdown')) {
            document.querySelectorAll('.action-dropdown.open').forEach(d => d.classList.remove('open'));
        }
    });
    
});
</script>
@endpush