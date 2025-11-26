@push('styles')
<style>
    /* Header & Filters */
    .shop-content-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
    .shop-content-header .header-left { display: flex; align-items: center; gap: 2rem; }
    .shop-content-header h2 { font-size: 1.75rem; font-weight: 700; color: #1a202c; }
    .btn-new-shop { background-color: #fff; color: #1a202c; border: 1.5px solid #e2e8f0; padding: 0.6rem 1.2rem; border-radius: 99px; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; }
    .filter-tabs { display: flex; gap: 0.5rem; background-color: #f8fafc; border-radius: 99px; padding: 4px; }
    .filter-tabs a { text-decoration: none; color: #64748b; padding: 0.5rem 1.25rem; border-radius: 99px; font-weight: 500; font-size: 0.875rem; }
    .filter-tabs a.active { background-color: #fff; color: #1a202c; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
    
    /* Shop Grid & Cards */
    .shop-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
    .shop-card { background-color: #f8fafc; border: 1px solid transparent; border-radius: 1.25rem; padding: 1.5rem; display: flex; flex-direction: column; transition: border-color 0.2s; }
    .shop-card:hover { border-color: #e2e8f0; }
    .shop-card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
    .status-badge { padding: 4px 10px; border-radius: 99px; font-size: 0.75rem; font-weight: 600; }
    .status-published, .status-1 { background-color: #dcfce7; color: #16a34a; }
    .status-paused, .status-0 { background-color: #fee2e2; color: #dc2626; }
    .card-actions { display: flex; align-items: center; gap: 0.75rem; }
    .action-btn { background: none; border: none; cursor: pointer; color: #94a3b8; }
    .action-btn:hover { color: #1a202c; }
    
    .shop-card-main { display: flex; gap: 1.5rem; align-items: flex-start; flex-grow: 1; }
    .shop-card-thumbnail img { width: 100px; height: 120px; object-fit: contain; border-radius: 0.75rem; background-color: #fff; padding: 0.5rem; border: 1px solid #eef2f6; }
    .shop-card-content h3 { font-size: 1.125rem; font-weight: 600; margin-bottom: 0.5rem; color: #1e293b; }
    .shop-card-content p { color: #64748b; margin-bottom: 1rem; line-height: 1.6; }
    .shop-card-footer { font-size: 1.25rem; font-weight: 700; color: #1a202c; margin-top: auto; }
    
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
    
    
    /* =============================================== */
/* ===         RESPONSIVE ADJUSTMENTS          === */
/* =============================================== */

/* For tablets and smaller devices (e.g., width less than 992px) */
@media (max-width: 991.98px) {
    .shop-grid {
        /* تغيير الشبكة إلى عمود واحد فقط */
        grid-template-columns: 1fr;
    }

    .shop-content-header {
        flex-direction: column; /* جعل الترويسة عمودية */
        align-items: flex-start; /* محاذاة العناصر للبداية */
        gap: 1.5rem;
    }
}

/* For mobile devices (e.g., width less than 768px) */
@media (max-width: 767.98px) {
    .shop-content-header .header-left {
        flex-direction: column; /* جعل العنوان والفلاتر عمودية */
        align-items: flex-start;
        width: 100%;
    }

    .filter-tabs {
        width: 100%;
        justify-content: space-between; /* توزيع الأزرار على كامل العرض */
    }

    .filter-tabs a {
        flex-grow: 1; /* جعل الأزرار تأخذ مساحة متساوية */
        text-align: center;
    }
    
    .shop-card-main {
        flex-direction: column; /* جعل الصورة والمحتوى عموديين */
    }

    .shop-card-thumbnail img {
        width: 100%; /* جعل الصورة تأخذ عرض البطاقة بالكامل */
        height: 180px; /* تعديل الارتفاع */
        object-fit: cover; /* تغيير طريقة عرض الصورة لتناسب المساحة */
    }

    .panel-content {
        max-width: 90%; /* جعل النموذج الجانبي يأخذ عرضًا أكبر على الموبايل */
    }
}

    
</style>
@endpush

{{-- Main Content for the Shop Tab --}}
<div class="shop-content-header">
    <div class="header-left">
        <h2>Shop</h2>
        <div class="filter-tabs">
            <a href="{{ route('settings.index', ['language' => app()->getLocale(), 'tab' => 'shop']) }}" class="filter-btn {{ !request('status') ? 'active' : '' }}">All</a>
            <a href="{{ route('settings.index', ['language' => app()->getLocale(), 'tab' => 'shop', 'status' => 'published']) }}" class="filter-btn {{ request('status') == 'published' ? 'active' : '' }}">Published</a>
            <a href="{{ route('settings.index', ['language' => app()->getLocale(), 'tab' => 'shop', 'status' => 'paused']) }}" class="filter-btn {{ request('status') == 'paused' ? 'active' : '' }}">Paused</a>
        </div>
    </div>
    <button id="newShopBtn" class="btn-new-shop"><i data-lucide="plus"></i> New Shop</button>
</div>

<div class="shop-grid">
    @forelse($products as $product)
    <div class="shop-card" data-product='@json($product)'>
        <div class="shop-card-main">
            <div class="shop-card-thumbnail">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
            </div>
            <div class="shop-card-content">
                <div class="shop-card-header">
                    <span class="status-badge status-{{ $product->is_active ? 'published' : 'paused' }}">{{ $product->is_active ? 'Published' : 'Paused' }}</span>
                    <div class="card-actions">
  @if($product->type === 'special')
        {{-- استبدل اسم الملف 'your-special-icon.svg' بالاسم الفعلي للأيقونة --}}
        <img src="{{ asset('public/assets/img/your-special-icon.svg') }}" alt="Special Product" style="width: 20px; height: 20px;">
    @endif
    
                        <button class="action-btn"><i data-lucide="bookmark"></i></button>
                        <div class="action-dropdown">
                            <button class="action-btn"><i data-lucide="more-horizontal"></i></button>
                            <div class="dropdown-menu">
                                <a href="#" class="edit-btn">Edit</a>
<form action="{{ route('shop.destroy', ['language' => app()->getLocale(), 'id' => $product->id]) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                        @csrf @method('DELETE')
                                    <button type="submit" class="delete-btn">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <h3>{{ $product->name }}</h3>
                <p>{{ Str::limit($product->description, 100) }}</p>
            </div>
        </div>
        <div class="shop-card-footer">
        @if($product->discounted_price > 0 && $product->discounted_price < $product->price)
            <span style="text-decoration: line-through; color: #94a3b8; font-size: 0.9em;"> <img src="{{ asset('public/assets/img/Group 1984077694.svg') }}" alt="currency" style="height: 0.8em; margin-left: 0.25rem;">{{ number_format($product->price, 2) }}</span>
            <span style="color: #16a34a;"> <img src="{{ asset('public/assets/img/Group 1984077694.svg') }}" alt="currency" style="height: 0.8em; margin-left: 0.25rem;">{{ number_format($product->discounted_price, 2) }}</span>
        @else
            <span> <img src="{{ asset('public/assets/img/Group 1984077694.svg') }}" alt="currency" style="height: 0.8em; margin-left: 0.25rem;">{{ number_format($product->price, 2) }}</span>
        @endif
        </div>
    </div>
    @empty
    <p>No products found.</p>
    @endforelse
</div>


                <div class="pagination-container">
                    {{ $products->appends(request()->query())->links('vendor.pagination.custom') }}
                </div>

        </main>
    </div>
</div>

<!-- =============================================== -->
<!-- ===         SLIDE-IN PANEL FOR SHOP         === -->
<!-- =============================================== -->
<div id="shopPanel" class="slide-in-panel">
    <div class="panel-overlay"></div>
    <div class="panel-content">
        <form id="shopForm" action="#" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <div class="panel-header">
                <h2 id="panelTitle">New Shop</h2>
                <button type="button" class="close-panel-btn"><i data-lucide="x"></i></button>
            </div>
            <div class="panel-body">
                <div class="form-group">
                    <label>Upload Shop Cover</label>
                    <div class="upload-box" onclick="document.getElementById('image_input').click();">
                        <i data-lucide="upload-cloud"></i>
                        <p>Click to upload image</p>
                    </div>
                    <input type="file" name="image" id="image_input" class="d-none">
                </div>
                <div class="form-group">
                    <label for="price">Shop Price</label>
                    <input type="number" step="0.01" name="price" id="price" class="form-control" placeholder="$19.99" required>
                </div>
                
                <div class="form-group">
            <label for="discounted_price">Price After Discount (Optional)</label>
            <input type="number" step="0.01" name="discounted_price" id="discounted_price" class="form-control" placeholder="$14.99">
        </div>
        
        <div class="form-group">
            <label for="type">Shop Type</label>
            <select name="type" id="type" class="form-control" required>
                <option value="normal">Normal</option>
                <option value="special">Special</option>
            </select>
        </div>
        
                <div class="form-group">
                    <label for="name">Shop title</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Ux mind seter Book" required>
                </div>
                <div class="form-group">
                    <label for="is_active">Shop status</label>
                    <select name="is_active" id="is_active" class="form-control" required>
                        <option value="1">Published</option>
                        <option value="0">Paused</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="description">Shop overview</label>
                    <textarea name="description" id="description" class="form-control" rows="4" placeholder="Lorem ipsum..."></textarea>
                </div>
                <div class="form-group">
                    <label for="sku">SKU</label>
                    <input type="text" name="sku" id="sku" class="form-control" placeholder="124224">
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <input type="text" name="category" id="category" class="form-control" placeholder="Crux Indoor Fast and Easy">
                </div>
                 <div class="form-group">
                    <label for="tags">Tag</label>
                    <input type="text" name="tags" id="tags" class="form-control" placeholder="accessories, business">
                </div>
            </div>
            <div class="panel-footer">
                <button type="button" class="footer-btn btn-cancel">Cancel</button>
                <button type="submit" class="footer-btn btn-save" id="saveBtn">Save</button>
            </div>
        </form>
    </div>
</div>


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- Panel Control for Shop ---
    const panel = document.getElementById('shopPanel');
    const newShopBtn = document.getElementById('newShopBtn');
    const contentArea = document.querySelector('.shop-grid'); // Main grid area
    
    if (panel && newShopBtn && contentArea) {
        const form = panel.querySelector('#shopForm');
        const title = panel.querySelector('#panelTitle');
        const methodInput = panel.querySelector('#formMethod');
        const saveBtn = panel.querySelector('#saveBtn');
        const closeBtns = panel.querySelectorAll('.close-panel-btn, .btn-cancel, .panel-overlay');

        const openPanel = (mode = 'create', data = null) => {
            if (mode === 'edit' && data) {
                title.textContent = 'Edit Shop Product';
                saveBtn.textContent = 'Save Changes';
                form.action = `/{{ app()->getLocale() }}/admin/shop/${data.id}`; 
                methodInput.value = 'PUT';

                // Populate form fields
                form.querySelector('[name="name"]').value = data.name || '';
                form.querySelector('[name="price"]').value = data.price || '';
                
                    form.querySelector('[name="discounted_price"]').value = data.discounted_price || '';
    form.querySelector('[name="type"]').value = data.type || 'normal';

                form.querySelector('[name="is_active"]').value = data.is_active ? '1' : '0';
                form.querySelector('[name="description"]').value = data.description || '';
                form.querySelector('[name="sku"]').value = data.sku || '';
                form.querySelector('[name="category"]').value = data.category || '';
                form.querySelector('[name="tags"]').value = data.tags || '';
            } else { // Create mode
                title.textContent = 'New Shop Product';
                saveBtn.textContent = 'Save';
                form.action = `{{ route('shop.store', app()->getLocale()) }}`;
                methodInput.value = 'POST';
                form.reset();
                    form.querySelector('[name="type"]').value = 'normal';

            }
            panel.classList.add('is-open');
        };
        
         const closePanel = () => panel.classList.remove('is-open');

        newShopBtn.addEventListener('click', () => openPanel('create'));
        panel.querySelectorAll('.close-panel-btn, .btn-cancel, .panel-overlay').forEach(btn => btn.addEventListener('click', closePanel));

        // Event Delegation for Edit/Delete
        document.querySelector('.shop-grid').addEventListener('click', function(e) {
            const editButton = e.target.closest('.edit-btn');
            if (editButton) {
                e.preventDefault();
                const card = editButton.closest('.shop-card');
                if (card && card.dataset.product) {
                    const productData = JSON.parse(card.dataset.product);
                    
                    // The fetch URL does not need to be hardcoded,
                    // We can just call openPanel directly.
                    // Let's assume edit route is not needed for just fetching data,
                    // as we already have the data in `data-product`.
                    openPanel('edit', productData);
                }
            }
        });

        // --- Dropdown Logic ---
        contentArea.addEventListener('click', function(e) {
            const actionBtn = e.target.closest('.action-dropdown .action-btn');
            if (actionBtn) {
                e.stopPropagation();
                const dropdown = actionBtn.closest('.action-dropdown');
                
                document.querySelectorAll('.action-dropdown.open').forEach(openDropdown => {
                    if (openDropdown !== dropdown) openDropdown.classList.remove('open');
                });
                
                dropdown.classList.toggle('open');
            }
        });

        window.addEventListener('click', () => {
            document.querySelectorAll('.action-dropdown.open').forEach(d => d.classList.remove('open'));
        });
    }
});
</script>
@endpush