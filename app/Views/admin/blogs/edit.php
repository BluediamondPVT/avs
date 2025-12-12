<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Blog - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-orange: #F26522;
            --secondary-orange: #D58C05;
            --dark-bg: #1a1d29;
            --card-bg: #ffffff;
            --text-dark: #2c3e50;
            --text-light: #6c757d;
            --border-color: #e9ecef;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e9ecef 100%);
            min-height: 100vh;
        }

        /* Modern Navbar */
        .admin-navbar {
            background: linear-gradient(135deg, var(--primary-orange) 0%, var(--secondary-orange) 100%);
            box-shadow: 0 4px 20px rgba(242, 101, 34, 0.2);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            animation: slideDown 0.5s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .admin-navbar .navbar-brand {
            font-size: 1.3rem;
            font-weight: 700;
            color: #fff !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-navbar .navbar-brand i {
            font-size: 1.6rem;
        }

        .btn-logout {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid #fff;
            color: #fff !important;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-logout:hover {
            background: #fff;
            color: var(--primary-orange) !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        /* Main Container */
        .main-container {
            padding: 2.5rem 0 4rem;
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Page Header */
        .page-header {
            margin-bottom: 2.5rem;
            animation: slideUp 0.5s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-header h2 {
            color: var(--text-dark);
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 0;
        }

        .page-header h2 i {
            color: var(--primary-orange);
            font-size: 2.2rem;
        }

        .breadcrumb {
            background: transparent;
            padding: 0.5rem 0 0;
            margin: 0;
        }

        .breadcrumb-item a {
            color: var(--text-light);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .breadcrumb-item a:hover {
            color: var(--primary-orange);
        }

        .breadcrumb-item.active {
            color: var(--text-dark);
            font-weight: 600;
        }

        /* Form Card */
        .form-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.08);
            padding: 3rem;
            animation: slideUp 0.6s ease 0.1s backwards;
        }

        /* Error Alert */
        .error-alert {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            border-left: 4px solid var(--danger-color);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            animation: shake 0.5s;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .error-alert h6 {
            color: var(--danger-color);
            font-weight: 700;
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .error-alert ul {
            margin: 0;
            padding-left: 1.5rem;
            color: #991b1b;
        }

        .error-alert li {
            margin-bottom: 0.3rem;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 2rem;
        }

        .form-label {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.7rem;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.95rem;
        }

        .form-label i {
            color: var(--primary-orange);
            font-size: 1.1rem;
        }

        .required-star {
            color: var(--danger-color);
            margin-left: 3px;
        }

        /* Input Fields */
        .form-control {
            border: 2px solid var(--border-color);
            border-radius: 12px;
            padding: 0.85rem 1.2rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .form-control:focus {
            background: #fff;
            border-color: var(--primary-orange);
            box-shadow: 0 0 0 4px rgba(242, 101, 34, 0.1);
            outline: none;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 150px;
        }

        .char-count {
            font-size: 0.85rem;
            color: var(--text-light);
            margin-top: 0.5rem;
            text-align: right;
        }

        /* Image Section */
        .image-section {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 2rem;
            border: 2px dashed var(--border-color);
        }

        .image-section-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--border-color);
        }

        .image-section-header h5 {
            margin: 0;
            color: var(--text-dark);
            font-weight: 700;
        }

        .image-section-header i {
            color: var(--primary-orange);
            font-size: 1.5rem;
        }

        /* Current Image Display */
        .current-image-container {
            margin-bottom: 2rem;
        }

        .image-wrapper {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            max-width: 500px;
        }

        .current-image {
            width: 100%;
            height: auto;
            display: block;
            max-height: 400px;
            object-fit: cover;
        }

        .image-overlay {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(10px);
            color: #fff;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .no-image-placeholder {
            background: linear-gradient(135deg, #e5e7eb, #d1d5db);
            height: 250px;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
        }

        .no-image-placeholder i {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .no-image-placeholder p {
            margin: 0;
            font-weight: 600;
        }

        /* Change Image Section */
        .change-image-container {
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 2px solid var(--border-color);
        }

        .file-upload-wrapper {
            position: relative;
        }

        .file-drop-area {
            border: 3px dashed var(--border-color);
            border-radius: 15px;
            padding: 2.5rem 2rem;
            text-align: center;
            background: #fff;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }

        .file-drop-area:hover,
        .file-drop-area.drag-over {
            border-color: var(--primary-orange);
            background: linear-gradient(135deg, rgba(242, 101, 34, 0.05), rgba(213, 140, 5, 0.05));
            transform: scale(1.02);
        }

        .upload-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 1.2rem;
            background: linear-gradient(135deg, var(--primary-orange) 0%, var(--secondary-orange) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .upload-icon i {
            font-size: 2rem;
            color: #fff;
        }

        .file-drop-area h6 {
            color: var(--text-dark);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .file-drop-area p {
            color: var(--text-light);
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .file-drop-area .btn-browse {
            background: linear-gradient(135deg, var(--primary-orange) 0%, var(--secondary-orange) 100%);
            color: #fff;
            border: none;
            padding: 0.6rem 1.8rem;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .file-drop-area .btn-browse:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(242, 101, 34, 0.3);
        }

        .file-input {
            display: none;
        }

        .file-info {
            font-size: 0.8rem;
            color: var(--text-light);
            margin-top: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
        }

        .file-info i {
            color: var(--secondary-orange);
        }

        .helper-text {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            border-left: 4px solid var(--secondary-orange);
            padding: 1rem 1.2rem;
            border-radius: 8px;
            margin-top: 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .helper-text i {
            color: var(--secondary-orange);
            font-size: 1.3rem;
        }

        .helper-text p {
            margin: 0;
            color: #78350f;
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* New Image Preview */
        .new-image-preview {
            margin-top: 1.5rem;
            display: none;
            animation: slideUp 0.3s ease;
        }

        .new-image-preview.active {
            display: block;
        }

        .preview-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .preview-header h6 {
            color: var(--text-dark);
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .preview-header h6 i {
            color: var(--success-color);
        }

        .btn-remove {
            background: var(--danger-color);
            border: none;
            color: #fff;
            padding: 0.4rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-remove:hover {
            background: #dc2626;
            transform: translateY(-2px);
        }

        .preview-image-wrapper {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            max-width: 500px;
        }

        .preview-image {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
        }

        /* Form Buttons */
        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2.5rem;
            padding-top: 2rem;
            border-top: 2px solid var(--border-color);
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--success-color) 0%, #059669 100%);
            border: none;
            color: #fff;
            padding: 0.9rem 2.5rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(16, 185, 129, 0.4);
            color: #fff;
        }

        .btn-cancel {
            background: #6c757d;
            border: none;
            color: #fff;
            padding: 0.9rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-cancel:hover {
            background: #5a6268;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(108, 117, 125, 0.3);
            color: #fff;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-card {
                padding: 2rem 1.5rem;
            }

            .image-section {
                padding: 1.5rem;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn-submit,
            .btn-cancel {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Modern Navbar -->
    <nav class="navbar admin-navbar">
        <div class="container-fluid">
            <span class="navbar-brand">
                <i class="bi bi-pencil-square"></i>
                Admin Panel - Edit Blog
            </span>
            <a href="<?= base_url('admin/logout') ?>" class="btn btn-logout">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </a>
        </div>
    </nav>

    <div class="container main-container">
        <!-- Page Header -->
        <div class="page-header">
            <h2>
                <i class="bi bi-pencil-fill"></i>
                Edit Blog Post
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url('admin/blogs') ?>">
                            <i class="bi bi-house-door-fill"></i> Manage Blogs
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Blog #<?= $blog['id'] ?></li>
                </ol>
            </nav>
        </div>

        <!-- Form Card -->
        <div class="form-card">
            <!-- Error Alert -->
            <?php if(session()->get('errors')): ?>
                <div class="error-alert">
                    <h6>
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        Please fix the following errors:
                    </h6>
                    <ul>
                        <?php foreach(session()->get('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('admin/blogs/update/' . $blog['id']) ?>" method="post" enctype="multipart/form-data" id="editBlogForm">
                <!-- Title Field -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="bi bi-type"></i>
                        Blog Title
                        <span class="required-star">*</span>
                    </label>
                    <input type="text" 
                           name="title" 
                           id="title"
                           class="form-control" 
                           placeholder="Enter an engaging blog title..."
                           value="<?= esc($blog['title']) ?>" 
                           required
                           maxlength="200">
                    <div class="char-count">
                        <span id="titleCount">0</span>/200 characters
                    </div>
                </div>

                <!-- Description Field -->
                <div class="form-group">
                    <label class="form-label">
                        <i class="bi bi-file-text"></i>
                        Blog Description
                        <span class="required-star">*</span>
                    </label>
                    <textarea name="description" 
                              id="description"
                              class="form-control" 
                              placeholder="Write your blog content here..."
                              required
                              maxlength="5000"><?= esc($blog['description']) ?></textarea>
                    <div class="char-count">
                        <span id="descCount">0</span>/5000 characters
                    </div>
                </div>

                <!-- Image Section -->
                <div class="form-group">
                    <div class="image-section">
                        <div class="image-section-header">
                            <i class="bi bi-images"></i>
                            <h5>Featured Image Management</h5>
                        </div>

                        <!-- Current Image -->
                        <div class="current-image-container">
                            <label class="form-label">
                                <i class="bi bi-image-fill"></i>
                                Current Image
                            </label>
                            <?php if(!empty($blog['image'])): ?>
                                <div class="image-wrapper">
                                    <img src="<?= base_url('uploads/' . $blog['image']) ?>" 
                                         class="current-image" 
                                         alt="Current blog image">
                                    <div class="image-overlay">
                                        <i class="bi bi-check-circle-fill"></i>
                                        Active Image
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="no-image-placeholder">
                                    <i class="bi bi-image"></i>
                                    <p>No image currently uploaded</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Change Image -->
                        <div class="change-image-container">
                            <label class="form-label">
                                <i class="bi bi-arrow-repeat"></i>
                                Replace Image (Optional)
                            </label>

                            <div class="file-upload-wrapper">
                                <div class="file-drop-area" id="fileDropArea">
                                    <div class="upload-icon">
                                        <i class="bi bi-cloud-arrow-up-fill"></i>
                                    </div>
                                    <h6>Drop new image here or click to browse</h6>
                                    <p>Replace the current image with a new one</p>
                                    <button type="button" class="btn-browse" onclick="document.getElementById('fileInput').click()">
                                        <i class="bi bi-folder2-open"></i>
                                        Choose New Image
                                    </button>
                                    <input type="file" 
                                           name="image" 
                                           id="fileInput"
                                           class="file-input" 
                                           accept="image/jpeg,image/png,image/jpg,image/gif">
                                    <div class="file-info">
                                        <i class="bi bi-info-circle-fill"></i>
                                        Max: 2MB | Formats: JPG, PNG, GIF
                                    </div>
                                </div>

                                <div class="helper-text">
                                    <i class="bi bi-lightbulb-fill"></i>
                                    <p><strong>Tip:</strong> Leave empty to keep the current image. Upload a new file only if you want to replace it.</p>
                                </div>

                                <div class="new-image-preview" id="newImagePreview">
                                    <div class="preview-header">
                                        <h6>
                                            <i class="bi bi-check-circle-fill"></i>
                                            New Image Preview
                                        </h6>
                                        <button type="button" class="btn-remove" onclick="removeFile()">
                                            <i class="bi bi-x-circle"></i>
                                            Remove
                                        </button>
                                    </div>
                                    <div class="preview-image-wrapper">
                                        <img id="previewImage" class="preview-image" src="" alt="New image preview">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <i class="bi bi-check-circle-fill"></i>
                        Update Blog Post
                    </button>
                    <a href="<?= base_url('admin/blogs') ?>" class="btn-cancel">
                        <i class="bi bi-x-circle"></i>
                        Cancel Changes
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Character Counter
        const titleInput = document.getElementById('title');
        const descInput = document.getElementById('description');
        const titleCount = document.getElementById('titleCount');
        const descCount = document.getElementById('descCount');

        function updateCharCount() {
            titleCount.textContent = titleInput.value.length;
            descCount.textContent = descInput.value.length;
        }

        titleInput.addEventListener('input', updateCharCount);
        descInput.addEventListener('input', updateCharCount);

        // Initialize counts
        updateCharCount();

        // Drag and Drop Functionality
        const fileDropArea = document.getElementById('fileDropArea');
        const fileInput = document.getElementById('fileInput');
        const newImagePreview = document.getElementById('newImagePreview');
        const previewImage = document.getElementById('previewImage');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            fileDropArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            fileDropArea.addEventListener(eventName, () => {
                fileDropArea.classList.add('drag-over');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            fileDropArea.addEventListener(eventName, () => {
                fileDropArea.classList.remove('drag-over');
            }, false);
        });

        fileDropArea.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            if(files.length > 0) {
                fileInput.files = files;
                handleFiles(files);
            }
        }

        fileInput.addEventListener('change', function() {
            handleFiles(this.files);
        });

        function handleFiles(files) {
            if(files.length > 0) {
                const file = files[0];
                
                // Validate file type
                if(!file.type.match('image.*')) {
                    alert('Please select an image file!');
                    return;
                }

                // Validate file size (2MB)
                if(file.size > 2 * 1024 * 1024) {
                    alert('File size must be less than 2MB!');
                    return;
                }

                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    newImagePreview.classList.add('active');
                }
                reader.readAsDataURL(file);
            }
        }

        function removeFile() {
            fileInput.value = '';
            previewImage.src = '';
            newImagePreview.classList.remove('active');
        }

        // Form Submission Animation
        const form = document.getElementById('editBlogForm');
        const submitBtn = form.querySelector('.btn-submit');

        form.addEventListener('submit', function(e) {
            submitBtn.innerHTML = '<i class="bi bi-arrow-repeat"></i> Updating Blog...';
            submitBtn.style.opacity = '0.7';
            submitBtn.style.pointerEvents = 'none';
        });
    </script>
</body>
</html>
