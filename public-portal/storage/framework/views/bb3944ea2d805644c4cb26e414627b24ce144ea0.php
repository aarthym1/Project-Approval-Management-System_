<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>PAMS | Public Portal</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Styles -->
        <style>
            :root {
                --primary-color: #556ee6;
                --primary-dark: #485ec4;
                --bg-light: #f8f9fa;
                --text-dark: #495057;
                --text-muted: #74788d;
                --card-shadow: 0 0.75rem 1.5rem rgba(18, 38, 63, 0.03);
            }
            
            body {
                font-family: 'Figtree', sans-serif;
                background-color: var(--bg-light);
                color: var(--text-dark);
                line-height: 1.6;
                margin: 0;
            }

            .container {
                max-width: 1100px;
                margin: 0 auto;
                padding: 40px 20px;
            }

            header {
                text-align: center;
                margin-bottom: 50px;
            }

            h1 {
                font-weight: 700;
                color: #343a40;
                margin-bottom: 10px;
                font-size: 2.5rem;
            }

            .subtitle {
                color: var(--text-muted);
                font-size: 1.1rem;
            }

            .search-box {
                max-width: 600px;
                margin: 0 auto 40px;
                position: relative;
            }

            .search-box input {
                width: 100%;
                padding: 15px 25px;
                padding-right: 60px;
                border: 1px solid #ced4da;
                border-radius: 50px;
                font-size: 1rem;
                box-shadow: var(--card-shadow);
                transition: all 0.3s;
                box-sizing: border-box;
            }

            .search-box input:focus {
                outline: none;
                border-color: var(--primary-color);
                box-shadow: 0 0 0 3px rgba(85, 110, 230, 0.1);
            }

            .search-box button {
                position: absolute;
                right: 10px;
                top: 50%;
                transform: translateY(-50%);
                background: var(--primary-color);
                color: white;
                border: none;
                width: 45px;
                height: 45px;
                border-radius: 50%;
                cursor: pointer;
                transition: background 0.3s;
            }

            .search-box button:hover {
                background: var(--primary-dark);
            }

            .project-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(100%, 1fr));
                gap: 25px;
            }

            .project-card {
                background: white;
                border-radius: 12px;
                padding: 30px;
                box-shadow: var(--card-shadow);
                transition: transform 0.3s, box-shadow 0.3s;
                border: 1px solid rgba(0,0,0,0.05);
            }

            .project-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 1rem 3rem rgba(18, 38, 63, 0.1);
            }

            .project-title {
                margin: 0 0 15px 0;
                font-size: 1.4rem;
                color: var(--primary-color);
                font-weight: 600;
            }

            .project-desc {
                color: var(--text-dark);
                margin-bottom: 20px;
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .project-meta {
                display: flex;
                flex-wrap: wrap;
                gap: 20px;
                margin-bottom: 25px;
                font-size: 0.9rem;
                color: var(--text-muted);
            }

            .meta-item i {
                margin-right: 5px;
                color: var(--primary-color);
            }

            .btn-download {
                display: inline-flex;
                align-items: center;
                background-color: var(--primary-color);
                color: white;
                padding: 10px 20px;
                border-radius: 6px;
                text-decoration: none;
                font-weight: 500;
                font-size: 0.9rem;
                transition: all 0.3s;
            }

            .btn-download:hover {
                background-color: var(--primary-dark);
                box-shadow: 0 4px 12px rgba(85, 110, 230, 0.2);
            }

            .btn-download i {
                margin-right: 8px;
            }

            .pagination {
                margin-top: 40px;
                display: flex;
                justify-content: center;
            }

            .no-results {
                text-align: center;
                padding: 50px;
                color: var(--text-muted);
            }

            @media (max-width: 768px) {
                h1 { font-size: 2rem; }
                .container { padding: 20px 15px; }
            }
        </style>
    </head>
    <body>
        <div class="container">
            <header>
                <h1>PAMS Public Portal</h1>
                <p class="subtitle">Showcase of Completed Final Year Projects</p>
            </header>

            <div class="search-box">
                <form action="<?php echo e(route('search')); ?>" method="GET">
                    <input type="text" name="q" placeholder="Search projects by title..." value="<?php echo e($query ?? ''); ?>">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>

            <?php if(session('error')): ?>
                <div style="background: #fde8e8; color: #c81e1e; padding: 15px; border-radius: 8px; margin-bottom: 30px; text-align: center;">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <div class="project-grid">
                <?php $__empty_1 = true; $__currentLoopData = $projects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $project): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="project-card">
                        <h2 class="project-title"><?php echo e($project->title); ?></h2>
                        <div class="project-desc"><?php echo e($project->description); ?></div>
                        
                        <div class="project-meta">
                            <div class="meta-item">
                                <i class="fas fa-user-graduate"></i>
                                <strong>Student:</strong> <?php echo e($project->projectStudent->full_name ?? 'N/A'); ?>

                            </div>
                            <div class="meta-item">
                                <i class="fas fa-chalkboard-teacher"></i>
                                <strong>Supervisor:</strong> <?php echo e($project->lecturer->full_name ?? 'N/A'); ?>

                            </div>
                            <div class="meta-item">
                                <i class="fas fa-folder-open"></i>
                                <strong>Category:</strong> <?php echo e($project->projectCategory->name ?? 'Completed Project'); ?>

                            </div>
                        </div>

                        <?php if($project->uploads->count() > 0): ?>
                            <a href="<?php echo e(route('download', $project->uploads->first()->id)); ?>" class="btn-download">
                                <i class="fas fa-file-pdf"></i> Download Abstract
                            </a>
                        <?php else: ?>
                            <span style="color: var(--text-muted); font-size: 0.85rem; font-style: italic;">
                                <i class="fas fa-info-circle"></i> Abstract not available
                            </span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="no-results">
                        <i class="fas fa-search" style="font-size: 3rem; margin-bottom: 15px; display: block; opacity: 0.2;"></i>
                        <p>No completed projects found.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="pagination">
                <?php echo e($projects->links()); ?>

            </div>
        </div>
    </body>
</html>

<?php /**PATH C:\Users\amalm\Downloads\xampp\htdocs\fyp-ms\public-portal\resources\views/welcome.blade.php ENDPATH**/ ?>