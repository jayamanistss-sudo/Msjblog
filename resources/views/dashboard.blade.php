<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MSJ Blog - Developer Community</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-blue: #2563eb;
            --dark-blue: #1e40af;
            --light-blue: #60a5fa;
            --bg-light: #f8fafc;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #f8fafc 100%);
            min-height: 100vh;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            box-shadow: 0 4px 30px rgba(0,0,0,0.05);
            padding: 1rem 0;
            border-bottom: 1px solid rgba(37, 99, 235, 0.1);
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-blue), var(--light-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            transition: all 0.3s;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        .nav-link {
            color: #374151 !important;
            font-weight: 600;
            margin: 0 10px;
            transition: all 0.3s;
            position: relative;
            font-size: 0.95rem;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            width: 0;
            height: 3px;
            background: var(--primary-blue);
            transition: all 0.3s;
            transform: translateX(-50%);
            border-radius: 10px;
        }

        .nav-link:hover::after {
            width: 80%;
        }

        .nav-link:hover {
            color: var(--primary-blue) !important;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
            position: relative;
            overflow: hidden;
        }

        .btn-primary-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .btn-primary-custom:hover::before {
            left: 100%;
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
        }

        .btn-primary-custom:active {
            transform: translateY(-1px);
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        .main-content {
            padding: 30px 0;
        }

        .left-sidebar {
            position: sticky;
            top: 90px;
            animation: slideInLeft 0.8s ease-out;
        }

        .center-feed {
            animation: fadeIn 0.8s ease-out;
        }

        .right-sidebar {
            position: sticky;
            top: 90px;
            animation: slideInRight 0.8s ease-out;
        }

        .profile-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 35px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.5);
            position: relative;
            overflow: hidden;
        }

        .profile-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.05) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }

        .profile-avatar {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-blue), var(--light-blue));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2.8rem;
            color: white;
            font-weight: bold;
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
            border: 4px solid white;
            position: relative;
            z-index: 1;
        }

        .profile-card h5 {
            margin: 15px 0 8px;
            color: #1f2937;
            font-weight: 700;
            font-size: 1.3rem;
            position: relative;
            z-index: 1;
        }

        .profile-card p {
            color: #6b7280;
            font-size: 0.95rem;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }

        .profile-stats {
            display: flex;
            justify-content: space-around;
            padding: 20px 0;
            border-top: 2px solid rgba(37, 99, 235, 0.1);
            margin-top: 20px;
            position: relative;
            z-index: 1;
        }

        .profile-stat {
            text-align: center;
            transition: transform 0.3s;
        }

        .profile-stat:hover {
            transform: translateY(-5px);
        }

        .profile-stat-number {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-blue), var(--light-blue));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .profile-stat-label {
            font-size: 0.85rem;
            color: #6b7280;
            font-weight: 600;
            margin-top: 4px;
        }

        .sidebar-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 25px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .sidebar-card h6 {
            color: #1f2937;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.05rem;
        }

        .blog-item {
            padding: 18px;
            border-radius: 16px;
            margin-bottom: 12px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            border: 2px solid transparent;
            background: rgba(248, 250, 252, 0.5);
        }

        .blog-item:hover {
            background: white;
            border-color: var(--primary-blue);
            transform: translateX(8px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.15);
        }

        .blog-item h6 {
            font-size: 0.98rem;
            margin-bottom: 8px;
            color: #1f2937;
            font-weight: 600;
        }

        .blog-item small {
            color: #6b7280;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 0.85rem;
        }

        .job-item {
            padding: 18px;
            border-radius: 16px;
            margin-bottom: 12px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            border: 2px solid transparent;
            background: rgba(248, 250, 252, 0.5);
        }

        .job-item:hover {
            background: white;
            border-color: var(--primary-blue);
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 12px 28px rgba(37, 99, 235, 0.2);
        }

        .job-item h6 {
            font-size: 0.98rem;
            margin-bottom: 8px;
            color: #1f2937;
            font-weight: 600;
        }

        .job-item .company {
            color: #6b7280;
            font-size: 0.88rem;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .job-badge {
            display: inline-block;
            background: linear-gradient(135deg, #dbeafe, #bfdbfe);
            color: var(--primary-blue);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            margin-right: 6px;
            font-weight: 600;
            border: 1px solid rgba(37, 99, 235, 0.2);
        }

        .create-post-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 16px;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .create-post-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-blue), var(--light-blue));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }

        .create-post-input {
            flex: 1;
            border: 2px solid #e5e7eb;
            border-radius: 30px;
            padding: 14px 24px;
            background: rgba(249, 250, 251, 0.8);
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 500;
            color: #6b7280;
        }

        .create-post-input:hover {
            background: white;
            border-color: var(--primary-blue);
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.1);
        }

        .feed-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 28px;
            margin-bottom: 24px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 0;
            transform: translateY(30px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .feed-card.show {
            opacity: 1;
            transform: translateY(0);
        }

        .feed-card:hover {
            box-shadow: 0 15px 50px rgba(0,0,0,0.12);
            transform: translateY(-5px);
            border-color: rgba(37, 99, 235, 0.2);
        }

        .feed-header {
            display: flex;
            align-items: center;
            margin-bottom: 18px;
        }

        .feed-avatar {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-blue), var(--light-blue));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin-right: 16px;
            font-size: 1.3rem;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
            border: 3px solid white;
        }

        .feed-user-info h6 {
            margin: 0;
            font-weight: 700;
            color: #1f2937;
            font-size: 1.05rem;
        }

        .feed-user-info small {
            color: #6b7280;
            font-weight: 500;
        }

        .feed-content {
            margin-bottom: 18px;
            color: #374151;
            line-height: 1.7;
            font-size: 1rem;
        }

        .feed-image {
            width: 100%;
            height: 320px;
            border-radius: 18px;
            background: linear-gradient(135deg, #dbeafe, #93c5fd);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            font-size: 5rem;
            color: var(--primary-blue);
            box-shadow: 0 8px 25px rgba(37, 99, 235, 0.2);
            transition: transform 0.3s;
        }

        .feed-image:hover {
            transform: scale(1.02);
        }

        .feed-actions {
            display: flex;
            justify-content: space-around;
            padding-top: 18px;
            border-top: 2px solid rgba(37, 99, 235, 0.1);
            gap: 10px;
        }

        .feed-action-btn {
            background: none;
            border: none;
            color: #6b7280;
            font-weight: 600;
            padding: 10px 24px;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
            flex: 1;
            justify-content: center;
        }

        .feed-action-btn:hover {
            background: rgba(37, 99, 235, 0.08);
            color: var(--primary-blue);
            transform: translateY(-2px);
        }

        .feed-action-btn.active {
            color: var(--primary-blue);
            background: rgba(37, 99, 235, 0.1);
        }

        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(37, 99, 235, 0.2);
            border-top-color: var(--primary-blue);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @media (max-width: 992px) {
            .left-sidebar, .right-sidebar {
                position: static;
            }
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--primary-blue), var(--light-blue));
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--dark-blue);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-code"></i> MSJ Blog</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#feeds">Feeds</a></li>
                    <li class="nav-item"><a class="nav-link" href="#blogs">Blogs</a></li>
                    <li class="nav-item"><a class="nav-link" href="#jobs">Jobs</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="main-content">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="left-sidebar">
                        <div class="profile-card">
                            <div class="profile-avatar">JD</div>
                            <h5>John Developer</h5>
                            <p>Full Stack Developer</p>
                            <div style="margin: 15px 0;">
                                <span class="job-badge">React</span>
                                <span class="job-badge">Node.js</span>
                                <span class="job-badge">MongoDB</span>
                            </div>
                            <div class="profile-stats">
                                <div class="profile-stat">
                                    <div class="profile-stat-number">24</div>
                                    <div class="profile-stat-label">Posts</div>
                                </div>
                                <div class="profile-stat">
                                    <div class="profile-stat-number">156</div>
                                    <div class="profile-stat-label">Followers</div>
                                </div>
                            </div>
                            <button class="btn btn-primary-custom w-100 mt-3">View Profile</button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="center-feed">
                        <div class="create-post-card">
                            <div class="create-post-avatar">JD</div>
                            <div class="create-post-input">Start a post...</div>
                            <button class="btn btn-primary-custom">
                                <i class="fas fa-image"></i>
                            </button>
                        </div>

                        <div id="feedsList">
                            <div class="feed-card">
                                <div class="feed-header">
                                    <div class="feed-avatar">SK</div>
                                    <div class="feed-user-info">
                                        <h6>Sarah Kumar</h6>
                                        <small><i class="fas fa-clock"></i> 2h ago</small>
                                    </div>
                                </div>
                                <div class="feed-content">
                                    Just completed an amazing project using React 18 and TypeScript! The new concurrent features are a game-changer for performance. 🚀
                                    <br><br>
                                    #React #TypeScript #WebDevelopment
                                </div>
                                <div class="feed-image">
                                    <i class="fab fa-react"></i>
                                </div>
                                <div class="feed-actions">
                                    <button class="feed-action-btn" onclick="toggleLike(this)">
                                        <i class="far fa-thumbs-up"></i>
                                        <span>124</span>
                                    </button>
                                    <button class="feed-action-btn">
                                        <i class="far fa-comment"></i>
                                        <span>18</span>
                                    </button>
                                    <button class="feed-action-btn">
                                        <i class="far fa-share-square"></i>
                                        <span>Share</span>
                                    </button>
                                </div>
                            </div>

                            <div class="feed-card">
                                <div class="feed-header">
                                    <div class="feed-avatar" style="background: linear-gradient(135deg, #f59e0b, #ef4444);">MP</div>
                                    <div class="feed-user-info">
                                        <h6>Michael Park</h6>
                                        <small><i class="fas fa-clock"></i> 5h ago</small>
                                    </div>
                                </div>
                                <div class="feed-content">
                                    🎓 New Course Alert! "Advanced Node.js Patterns" is now live. Learn about microservices, event-driven architecture, and scalable backend systems.
                                    <br><br>
                                    Who's ready to level up their backend skills? 💪
                                </div>
                                <div class="feed-actions">
                                    <button class="feed-action-btn" onclick="toggleLike(this)">
                                        <i class="far fa-thumbs-up"></i>
                                        <span>89</span>
                                    </button>
                                    <button class="feed-action-btn">
                                        <i class="far fa-comment"></i>
                                        <span>12</span>
                                    </button>
                                    <button class="feed-action-btn">
                                        <i class="far fa-share-square"></i>
                                        <span>Share</span>
                                    </button>
                                </div>
                            </div>

                            <div class="feed-card">
                                <div class="feed-header">
                                    <div class="feed-avatar" style="background: linear-gradient(135deg, #10b981, #059669);">AL</div>
                                    <div class="feed-user-info">
                                        <h6>Alex Liu</h6>
                                        <small><i class="fas fa-clock"></i> 8h ago</small>
                                    </div>
                                </div>
                                <div class="feed-content">
                                    Successfully migrated 50+ microservices to Kubernetes! Here's what we learned:
                                    <br><br>
                                    ✅ Start small and iterate<br>
                                    ✅ Invest in monitoring from day one<br>
                                    ✅ Documentation is crucial
                                </div>
                                <div class="feed-image">
                                    <i class="fas fa-dharmachakra"></i>
                                </div>
                                <div class="feed-actions">
                                    <button class="feed-action-btn active" onclick="toggleLike(this)">
                                        <i class="fas fa-thumbs-up"></i>
                                        <span>267</span>
                                    </button>
                                    <button class="feed-action-btn">
                                        <i class="far fa-comment"></i>
                                        <span>43</span>
                                    </button>
                                    <button class="feed-action-btn">
                                        <i class="far fa-share-square"></i>
                                        <span>Share</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button class="btn btn-primary-custom" onclick="loadMoreFeeds()">
                                <i class="fas fa-sync-alt"></i> Load More Posts
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="right-sidebar">
                        <div class="sidebar-card">
                            <h6><i class="fas fa-fire text-danger"></i> Latest Blogs</h6>
                            <div class="blog-item">
                                <h6>Building Scalable Apps with Next.js 14</h6>
                                <small>
                                    <span><i class="far fa-eye"></i> 1.2k views</span>
                                    <span><i class="far fa-clock"></i> 2h ago</span>
                                </small>
                            </div>
                            <div class="blog-item">
                                <h6>Mastering TypeScript Generics</h6>
                                <small>
                                    <span><i class="far fa-eye"></i> 856 views</span>
                                    <span><i class="far fa-clock"></i> 5h ago</span>
                                </small>
                            </div>
                            <div class="blog-item">
                                <h6>Docker Best Practices 2025</h6>
                                <small>
                                    <span><i class="far fa-eye"></i> 2.1k views</span>
                                    <span><i class="far fa-clock"></i> 1d ago</span>
                                </small>
                            </div>
                            <div class="blog-item">
                                <h6>CSS Grid vs Flexbox Guide</h6>
                                <small>
                                    <span><i class="far fa-eye"></i> 1.8k views</span>
                                    <span><i class="far fa-clock"></i> 2d ago</span>
                                </small>
                            </div>
                        </div>

                        <div class="sidebar-card">
                            <h6><i class="fas fa-briefcase text-primary"></i> Job Openings</h6>
                            <div class="job-item">
                                <h6>Senior React Developer</h6>
                                <div class="company"><i class="fas fa-building"></i> Tech Corp</div>
                                <span class="job-badge">Remote</span>
                                <span class="job-badge">Full-time</span>
                            </div>
                            <div class="job-item">
                                <h6>Backend Engineer (Node.js)</h6>
                                <div class="company"><i class="fas fa-building"></i> StartupXYZ</div>
                                <span class="job-badge">Hybrid</span>
                                <span class="job-badge">Senior</span>
                            </div>
                            <div class="job-item">
                                <h6>DevOps Specialist</h6>
                                <div class="company"><i class="fas fa-building"></i> CloudTech</div>
                                <span class="job-badge">On-site</span>
                                <span class="job-badge">Mid-level</span>
                            </div>
                            <div class="job-item">
                                <h6>Full Stack Developer</h6>
                                <div class="company"><i class="fas fa-building"></i> Digital Agency</div>
                                <span class="job-badge">Remote</span>
                                <span class="job-badge">Contract</span>
                            </div>
                            <button class="btn btn-primary-custom w-100 mt-3">View All Jobs</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        window.addEventListener('load', () => {
            const feedCards = document.querySelectorAll('.feed-card');
            feedCards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('show');
                }, index * 150);
            });
        });

        function toggleLike(button) {
            button.classList.toggle('active');
            const icon = button.querySelector('i');
            if (button.classList.contains('active')) {
                icon.classList.remove('far');
                icon.classList.add('fas');
                button.style.animation = 'pulse 0.3s ease';
                setTimeout(() => {
                    button.style.animation = '';
                }, 300);
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
            }
        }

        function loadMoreFeeds() {
            const feedsList = document.getElementById('feedsList');
            const button = event.target;
            const originalText = button.innerHTML;
            
            button.innerHTML = '<span class="loading-spinner me-2"></span> Loading...';
            button.disabled = true;

            setTimeout(() => {
                const newFeeds = [
                    {
                        avatar: 'DM',
                        name: 'David Martinez',
                        time: '3d ago',
                        content: 'Just released my first Flutter app on both iOS and Android! The cross-platform development experience has been incredible. 📱✨',
                        gradient: 'linear-gradient(135deg, #06b6d4, #0891b2)',
                        likes: 145,
                        comments: 19
                    },
                    {
                        avatar: 'NH',
                        name: 'Nina Harris',
                        time: '4d ago',
                        content: 'Completed my certification in Machine Learning! Ready to tackle more challenging AI projects. 🤖🎓',
                        gradient: 'linear-gradient(135deg, #f97316, #ea580c)',
                        likes: 198,
                        comments: 27
                    }
                ];

                newFeeds.forEach((feed, index) => {
                    const feedCard = document.createElement('div');
                    feedCard.className = 'feed-card';
                    feedCard.innerHTML = `
                        <div class="feed-header">
                            <div class="feed-avatar" style="background: ${feed.gradient};">${feed.avatar}</div>
                            <div class="feed-user-info">
                                <h6>${feed.name}</h6>
                                <small><i class="fas fa-clock"></i> ${feed.time}</small>
                            </div>
                        </div>
                        <div class="feed-content">${feed.content}</div>
                        <div class="feed-actions">
                            <button class="feed-action-btn" onclick="toggleLike(this)">
                                <i class="far fa-thumbs-up"></i>
                                <span>${feed.likes}</span>
                            </button>
                            <button class="feed-action-btn">
                                <i class="far fa-comment"></i>
                                <span>${feed.comments}</span>
                            </button>
                            <button class="feed-action-btn">
                                <i class="far fa-share-square"></i>
                                <span>Share</span>
                            </button>
                        </div>
                    `;
                    feedsList.appendChild(feedCard);
                    
                    setTimeout(() => {
                        feedCard.classList.add('show');
                    }, index * 150);
                });

                button.innerHTML = originalText;
                button.disabled = false;
            }, 1500);
        }
    </script>
</body>
</html>