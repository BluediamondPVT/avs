<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Blogs - Admin Panel</title>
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
            font-size: 1.4rem;
            font-weight: 700;
            color: #fff !important;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-navbar .navbar-brand i {
            font-size: 1.8rem;
            animation: rotate 3s linear infinite;
        }

        @keyframes rotate {
            0%, 100% { transform: rotate(0deg); }
            50% { transform: rotate(15deg); }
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

        /* Container */
        .main-container {
            padding: 2.5rem 0;
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        /* Header Section */
        .page-header {
            background: #fff;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            margin: 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-header h2 i {
            color: var(--primary-orange);
            font-size: 2rem;
        }

        .btn-add-new {
            background: linear-gradient(135deg, var(--primary-orange) 0%, var(--secondary-orange) 100%);
            border: none;
            color: #fff;
            padding: 0.75rem 2rem;
            border-radius: 25px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(242, 101, 34, 0.3);
        }

        .btn-add-new:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(242, 101, 34, 0.4);
            color: #fff;
        }

        .btn-add-new i {
            font-size: 1.2rem;
        }

        /* Success Alert */
        .alert-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            border: none;
            border-radius: 12px;
            color: #fff;
            padding: 1rem 1.5rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideInRight 0.5s ease;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.2);
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .alert-success i {
            font-size: 1.5rem;
        }

        /* Modern Table Card */
        .table-card {
            background: #fff;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            animation: slideUp 0.6s ease 0.1s backwards;
        }

        .table-responsive {
            border-radius: 15px;
        }

        .modern-table {
            margin: 0;
            width: 100%;
        }

        .modern-table thead {
            background: linear-gradient(135deg, var(--primary-orange) 0%, var(--secondary-orange) 100%);
        }

        .modern-table thead th {
            color: #fff;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            padding: 1.2rem 1rem;
            border: none;
            vertical-align: middle;
        }

        .modern-table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid var(--border-color);
        }

        .modern-table tbody tr:hover {
            background: linear-gradient(to right, rgba(242, 101, 34, 0.05), rgba(213, 140, 5, 0.05));
            transform: scale(1.01);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .modern-table tbody td {
            padding: 1.2rem 1rem;
            vertical-align: middle;
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        .blog-id {
            font-weight: 700;
            color: var(--primary-orange);
            font-size: 1.1rem;
        }

        .blog-image-wrapper {
            width: 90px;
            height: 90px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
        }

        .blog-image-wrapper:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(242, 101, 34, 0.3);
        }

        .blog-image-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .no-image {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
        }

        .no-image i {
            font-size: 2.5rem;
        }

        .blog-title {
            font-weight: 600;
            color: var(--text-dark);
            line-height: 1.5;
            max-width: 400px;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-edit {
            background: linear-gradient(135deg, var(--secondary-orange), #eab308);
            border: none;
            color: #fff;
            padding: 0.6rem 1.3rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(213, 140, 5, 0.4);
            color: #fff;
        }

        .btn-delete {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            border: none;
            color: #fff;
            padding: 0.6rem 1.3rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.4);
            color: #fff;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-state i {
            font-size: 5rem;
            color: var(--primary-orange);
            opacity: 0.3;
            margin-bottom: 1.5rem;
        }

        .empty-state h4 {
            color: var(--text-dark);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: var(--text-light);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .page-header {
                flex-direction: column;
                gap: 1.5rem;
                text-align: center;
            }

            .action-buttons {
                flex-direction: column;
            }

            .blog-title {
                max-width: 100%;
            }
        }

        @media (max-width: 768px) {
            .modern-table {
                font-size: 0.85rem;
            }

            .modern-table thead {
                display: none;
            }

            .modern-table tbody tr {
                display: block;
                margin-bottom: 1.5rem;
                border: 1px solid var(--border-color);
                border-radius: 12px;
                padding: 1rem;
            }

            .modern-table tbody td {
                display: flex;
                justify-content: space-between;
                padding: 0.8rem 0;
                border: none;
            }

            .modern-table tbody td::before {
                content: attr(data-label);
                font-weight: 700;
                color: var(--primary-orange);
                text-transform: uppercase;
                font-size: 0.75rem;
            }

            .action-buttons {
                width: 100%;
                margin-top: 1rem;
            }

            .btn-edit, .btn-delete {
                flex: 1;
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
                <i class="bi bi-gear-fill"></i>
                Admin Panel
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
                <i class="bi bi-file-earmark-text-fill"></i>
                Manage Blogs
            </h2>
            <a href="<?= base_url('admin/blogs/create') ?>" class="btn btn-add-new">
                <i class="bi bi-plus-circle-fill"></i>
                Add New Blog
            </a>
        </div>

        <!-- Success Alert -->
        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <span><?= session()->getFlashdata('success') ?></span>
            </div>
        <?php endif; ?>

        <!-- Table Card -->
        <div class="table-card">
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th style="width: 80px;">ID</th>
                            <th style="width: 130px;">Image</th>
                            <th>Title</th>
                            <th style="width: 250px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($blogs)): ?>
                            <?php foreach($blogs as $blog): ?>
                            <tr>
                                <td data-label="ID" class="blog-id">#<?= $blog['id'] ?></td>
                                <td data-label="Image">
                                    <?php if(!empty($blog['image'])): ?>
                                        <div class="blog-image-wrapper">
                                            <img src="<?= base_url('uploads/' . $blog['image']) ?>" 
                                                 alt="<?= esc($blog['title']) ?>">
                                        </div>
                                    <?php else: ?>
                                        <div class="no-image">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td data-label="Title" class="blog-title">
                                    <?= esc($blog['title']) ?>
                                </td>
                                <td data-label="Actions">
                                    <div class="action-buttons">
                                        <a href="<?= base_url('admin/blogs/edit/' . $blog['id']) ?>" 
                                           class="btn btn-edit">
                                            <i class="bi bi-pencil-square"></i>
                                            Edit
                                        </a>
                                        <a href="<?= base_url('admin/blogs/delete/' . $blog['id']) ?>" 
                                           class="btn btn-delete" 
                                           onclick="return confirm('Are you sure you want to delete this blog?')">
                                            <i class="bi bi-trash3-fill"></i>
                                            Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <h4>No Blogs Found</h4>
                                        <p>Start by creating your first blog post!</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
