<?php require_once 'views/header.php'; ?>

<div class="upload-page">
    <div class="upload-card">
        <div class="upload-card-header">
            <h2>
                <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                    <polyline points="17 8 12 3 7 8"/>
                    <line x1="12" y1="3" x2="12" y2="15"/>
                </svg>
                Upload New Product
            </h2>
            <p>Fill in the details below and upload your digital file. It will be reviewed before going live.</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <form action="index.php?action=upload_product_process" method="POST" enctype="multipart/form-data" id="upload-form">

            <div class="form-row">
                <div class="form-group">
                    <label for="upload-title">Product Title *</label>
                    <input type="text" id="upload-title" name="title" placeholder="e.g. Ultimate Design Pack" required>
                </div>
                <div class="form-group">
                    <label for="upload-category">Category *</label>
                    <select id="upload-category" name="category" required onchange="onCategoryChange(this.value)">
                        <option value="">Select category…</option>
                        <option value="Software">💻 Software</option>
                        <option value="Ebooks">📚 Ebooks</option>
                        <option value="Music">🎵 Music</option>
                        <option value="Graphics">🎨 Graphics</option>
                        <option value="Video">🎬 Video</option>
                        <option value="Templates">📄 Templates</option>
                        <option value="Courses">🎓 Courses</option>
                        <option value="Other">📦 Other</option>
                    </select>
                </div>
                <div class="form-group" id="sub-category-group" style="display:none;">
                    <label for="upload-sub-category">Sub-Category</label>
                    <select id="upload-sub-category" name="sub_category">
                        <option value="">Select sub-category…</option>
                    </select>
                </div>
            </div>

            <div class="form-group" id="custom-category-group" style="display: none; animation: fadeUp 0.3s ease-out;">
                <label for="custom-category">Custom Category Name *</label>
                <input type="text" id="custom-category" name="custom_category" placeholder="e.g. Photography, Plugins, etc.">
            </div>

            <div class="form-group">
                <label for="upload-desc">Description *</label>
                <textarea id="upload-desc" name="description" rows="4" placeholder="Describe what buyers get…" required></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="upload-price">Price (USD) <span class="hint">— set 0 for free</span></label>
                    <input type="number" id="upload-price" name="price" min="0" step="0.01" value="0" placeholder="9.99">
                </div>
                <div class="form-group">
                    <label for="upload-thumb">Thumbnail Image <span class="hint">jpg/png/gif (optional)</span></label>
                    <input type="file" id="upload-thumb" name="thumbnail" accept="image/*">
                </div>
            </div>

            <div class="form-group">
                <label for="upload-file">
                    Product File *
                    <span class="hint">PDF, ZIP, RAR, MP4, MP3, PSD, AI, PNG, JPG</span>
                </label>
                <div class="file-drop-zone" id="file-drop-zone">
                    <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                        <polyline points="17 8 12 3 7 8"/>
                        <line x1="12" y1="3" x2="12" y2="15"/>
                    </svg>
                    <p>Drag & drop your file here, or <label for="upload-file" class="file-browse-label">browse</label></p>
                    <input type="file" id="upload-file" name="product_file"
                           accept=".pdf,.zip,.rar,.mp4,.mp3,.psd,.ai,.png,.jpg,.jpeg" required style="display:none;">
                    <span class="chosen-file" id="chosen-file-name">No file chosen</span>
                </div>
            </div>

            <div class="upload-actions">
                <a href="index.php?action=dashboard" class="btn btn-secondary" style="width:auto">Cancel</a>
                <button type="submit" class="btn btn-primary" id="submit-upload" style="width:auto">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <polyline points="17 8 12 3 7 8"/>
                        <line x1="12" y1="3" x2="12" y2="15"/>
                    </svg>
                    Submit for Review
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Sub-category map per main category
const subCategories = {
    Software:  ['Desktop Apps', 'Mobile Apps', 'Web Apps', 'Scripts & Automation', 'Plugins & Extensions', 'Games', 'Utilities'],
    Ebooks:    ['Business & Finance', 'Self-Help', 'Technology', 'Fiction', 'Non-Fiction', 'Academic', 'Cooking & Lifestyle'],
    Music:     ['Background / Ambient', 'Beats & Instrumentals', 'Sound Effects', 'Full Tracks', 'Loops & Samples', 'Podcasts'],
    Graphics:  ['Icons & UI Kits', 'Illustrations', 'Logo Templates', 'Stock Photos', 'Social Media Kits', 'Fonts & Typography', '3D Assets'],
    Video:     ['Stock Footage', 'Motion Graphics', 'Tutorials', 'Animations', 'Intros & Outros', 'Visual Effects'],
    Templates: ['Website Templates', 'Presentation Slides', 'Resume / CV', 'Spreadsheets', 'Email Templates', 'Print Designs'],
    Courses:   ['Development & Programming', 'Design & Creative', 'Business & Marketing', 'Photography', 'Music & Audio', 'Personal Development'],
    Other:     []
};

function onCategoryChange(value) {
    // Handle custom category input
    const customGroup = document.getElementById('custom-category-group');
    const customInput = document.getElementById('custom-category');
    if (value === 'Other') {
        customGroup.style.display = 'block';
        customInput.setAttribute('required', 'required');
        customInput.focus();
    } else {
        customGroup.style.display = 'none';
        customInput.removeAttribute('required');
    }

    // Handle sub-category dropdown
    const subGroup  = document.getElementById('sub-category-group');
    const subSelect = document.getElementById('upload-sub-category');
    const subs      = subCategories[value] || [];

    // Clear existing options
    subSelect.innerHTML = '<option value="">Select sub-category…</option>';

    if (subs.length > 0) {
        subs.forEach(s => {
            const opt = document.createElement('option');
            opt.value = s;
            opt.textContent = s;
            subSelect.appendChild(opt);
        });
        subGroup.style.display = 'block';
        subGroup.style.animation = 'fadeUp 0.3s ease-out';
    } else {
        subGroup.style.display = 'none';
    }
}

// File input display
document.getElementById('upload-file').addEventListener('change', function () {
    const name = this.files[0] ? this.files[0].name : 'No file chosen';
    document.getElementById('chosen-file-name').textContent = name;
    document.getElementById('file-drop-zone').classList.add('has-file');
});

// Drag & drop
const zone = document.getElementById('file-drop-zone');
zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('drag-over'); });
zone.addEventListener('dragleave', () => zone.classList.remove('drag-over'));
zone.addEventListener('drop', e => {
    e.preventDefault();
    zone.classList.remove('drag-over');
    const file = e.dataTransfer.files[0];
    if (file) {
        const input = document.getElementById('upload-file');
        const dt = new DataTransfer();
        dt.items.add(file);
        input.files = dt.files;
        document.getElementById('chosen-file-name').textContent = file.name;
        zone.classList.add('has-file');
    }
});
</script>

<?php require_once 'views/footer.php'; ?>
