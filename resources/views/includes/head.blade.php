<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CV - Mathius Ronald Kuncoro Jati | Mahasiswa Aktif</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --primary: #4361ee;
        --primary-dark: #3a56d4;
        --secondary: #7209b7;
        --accent: #f72585;
        --success: #4cc9f0;
        --dark: #1e1e2c;
        --light: #f8f9fa;
        --gray: #6c757d;
        --gray-light: #e9ecef;
        --gradient-primary: linear-gradient(135deg, #4361ee 0%, #3a0ca3 100%);
        --gradient-accent: linear-gradient(135deg, #f72585 0%, #b5179e 100%);
        --gradient-success: linear-gradient(135deg, #4cc9f0 0%, #4895ef 100%);
        --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        --shadow-lg: 0 10px 40px rgba(0, 0, 0, 0.12);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        line-height: 1.7;
        color: var(--dark);
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        min-height: 100vh;
    }

    .cv-container {
        display: flex;
        max-width: 1400px;
        margin: 2rem auto;
        background: white;
        border-radius: 24px;
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        min-height: calc(100vh - 4rem);
    }

    .cv-sidebar {
        width: 380px;
        background: var(--gradient-primary);
        color: white;
        padding: 2.5rem;
        position: relative;
        overflow: hidden;
    }

    .cv-sidebar::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
        background-size: 20px 20px;
        animation: float 20s linear infinite;
    }

    .cv-main-content {
        flex: 1;
        padding: 3rem;
        background: white;
        overflow-y: auto;
    }

    /* Profile Section */
    .profile-container {
        position: relative;
        margin-bottom: 2.5rem;
        text-align: center;
    }

    .profile-frame {
        width: 200px;
        height: 200px;
        margin: 0 auto 1.5rem;
        border-radius: 50%;
        padding: 6px;
        background: var(--gradient-accent);
        position: relative;
        z-index: 2;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
    }

    .profile-image {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid white;
    }

    .profile-name {
        font-size: 1.75rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        background: linear-gradient(135deg, #fff 0%, #e2e8f0 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .profile-title {
        color: rgba(255, 255, 255, 0.9);
        font-size: 1rem;
        font-weight: 500;
        background: rgba(255, 255, 255, 0.1);
        padding: 0.5rem 1rem;
        border-radius: 20px;
        display: inline-block;
        backdrop-filter: blur(10px);
    }

    /* Contact Section */
    .contact-section {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        padding: 1.5rem;
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        margin-bottom: 2rem;
    }

    .contact-item {
        display: flex;
        align-items: center;
        margin-bottom: 1.25rem;
        padding: 0.75rem;
        border-radius: 12px;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.05);
    }

    .contact-item:hover {
        background: rgba(255, 255, 255, 0.15);
        transform: translateX(5px);
    }

    .contact-item:last-child {
        margin-bottom: 0;
    }

    .contact-icon {
        width: 44px;
        height: 44px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .contact-label {
        display: block;
        font-size: 0.8rem;
        color: rgba(255, 255, 255, 0.7);
        margin-bottom: 0.2rem;
        font-weight: 500;
    }

    .contact-value {
        color: white;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.95rem;
        display: block;
    }

    .contact-value:hover {
        color: var(--accent);
    }

    /* Social Media */
    .social-section {
        margin-bottom: 2rem;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 1.25rem;
        color: white;
        position: relative;
        padding-left: 1rem;
    }

    .section-title::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 20px;
        background: var(--accent);
        border-radius: 2px;
    }

    .social-media-item {
        display: flex;
        align-items: center;
        padding: 1rem;
        border-radius: 16px;
        color: white;
        text-decoration: none;
        margin-bottom: 0.75rem;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .social-media-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        color: white;
        text-decoration: none;
    }

    .instagram-gradient {
        background: linear-gradient(135deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
    }

    .facebook-blue {
        background: linear-gradient(135deg, #1877f2 0%, #166fe5 100%);
    }

    .social-icon {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .social-info {
        flex: 1;
    }

    .social-platform {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 0.1rem;
    }

    .social-username {
        display: block;
        font-size: 0.8rem;
        opacity: 0.9;
    }

    /* Skills Section */
    .skills-section {
        margin-bottom: 2rem;
    }

    .skill-item {
        margin-bottom: 1.25rem;
    }

    .skill-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
    }

    .skill-name {
        font-weight: 600;
        color: white;
        font-size: 0.95rem;
    }

    .skill-percentage {
        font-weight: 700;
        color: var(--accent);
        font-size: 0.85rem;
    }

    .skill-track {
        height: 8px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        overflow: hidden;
        position: relative;
    }

    .skill-progress {
        height: 100%;
        background: var(--gradient-accent);
        border-radius: 10px;
        position: relative;
        transition: all 1.5s ease-in-out;
        transform-origin: left;
    }

    .skill-progress::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        width: 20px;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        animation: shimmer 2s infinite;
    }

    /* Languages */
    .language-item {
        margin-bottom: 1rem;
    }

    .language-track {
        height: 6px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
        overflow: hidden;
        margin-top: 0.5rem;
    }

    .language-progress {
        height: 100%;
        background: var(--success);
        border-radius: 10px;
        transition: all 1.5s ease-in-out;
    }

    /* Main Content Styles */
    .hero-section {
        margin-bottom: 3rem;
        text-align: center;
        padding: 2rem 0;
    }

    .cv-header {
        margin-bottom: 2rem;
    }

    .header-icon {
        width: 70px;
        height: 70px;
        background: var(--gradient-primary);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        color: white;
        font-size: 1.8rem;
        box-shadow: var(--shadow);
    }

    .text-gradient {
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 800;
        margin-bottom: 0.5rem;
    }

    .lead {
        font-size: 1.2rem;
        color: var(--gray);
        font-weight: 500;
        max-width: 800px;
        margin: 0 auto;
        line-height: 1.8;
    }

    /* Section Styles */
    .cv-section {
        margin-bottom: 3.5rem;
        position: relative;
    }

    .section-header {
        display: flex;
        align-items: center;
        margin-bottom: 2.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid var(--gray-light);
    }

    .section-icon {
        width: 60px;
        height: 60px;
        background: var(--gradient-primary);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1.5rem;
        color: white;
        font-size: 1.4rem;
        box-shadow: var(--shadow);
        flex-shrink: 0;
    }

    .section-title {
        font-weight: 800;
        color: var(--dark);
        font-size: 1.75rem;
        margin: 0;
    }

    /* Personal Info Cards */
    .personal-info-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        height: 100%;
        box-shadow: var(--shadow);
        border: 1px solid var(--gray-light);
        transition: all 0.3s ease;
    }

    .personal-info-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .personal-info-item {
        display: flex;
        align-items: center;
        margin-bottom: 1.75rem;
        padding: 0.75rem;
        border-radius: 12px;
        background: var(--light);
        transition: all 0.3s ease;
    }

    .personal-info-item:hover {
        background: white;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
    }

    .personal-info-item:last-child {
        margin-bottom: 0;
    }

    .personal-info-icon {
        width: 50px;
        height: 50px;
        background: var(--gradient-primary);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1.25rem;
        color: white;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .personal-info-label {
        display: block;
        font-size: 0.85rem;
        color: var(--gray);
        margin-bottom: 0.3rem;
        font-weight: 500;
    }

    .personal-info-value {
        font-weight: 700;
        color: var(--dark);
        font-size: 1rem;
    }

    /* About Section */
    .about-content {
        background: white;
        border-radius: 20px;
        padding: 2.5rem;
        box-shadow: var(--shadow);
        border: 1px solid var(--gray-light);
    }

    .personal-traits {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-top: 1.5rem;
    }

    .trait-badge {
        background: var(--gradient-success);
        color: white;
        padding: 0.6rem 1.25rem;
        border-radius: 25px;
        font-size: 0.85rem;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(76, 201, 240, 0.3);
    }

    /* Timeline Styles */
    .timeline {
        position: relative;
        padding-left: 3rem;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 1rem;
        top: 0;
        bottom: 0;
        width: 3px;
        background: var(--gradient-primary);
        border-radius: 2px;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 2.5rem;
    }

    .timeline-item:last-child {
        margin-bottom: 0;
    }

    .timeline-marker {
        position: absolute;
        left: -2.8rem;
        top: 1rem;
        width: 20px;
        height: 20px;
        background: var(--primary);
        border: 4px solid white;
        border-radius: 50%;
        box-shadow: 0 0 0 3px var(--primary), 0 4px 15px rgba(67, 97, 238, 0.3);
        z-index: 2;
    }

    .timeline-content {
        background: white;
        padding: 2rem;
        border-radius: 20px;
        box-shadow: var(--shadow);
        border-left: 4px solid var(--primary);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .timeline-content::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-primary);
    }

    .timeline-content:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .timeline-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .timeline-title {
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 0.5rem;
        font-size: 1.3rem;
    }

    .timeline-period {
        background: var(--gradient-primary);
        color: white;
        padding: 0.5rem 1.25rem;
        border-radius: 25px;
        font-size: 0.85rem;
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        flex-shrink: 0;
    }

    .timeline-subtitle {
        color: var(--primary);
        font-weight: 600;
        margin-bottom: 0.75rem;
        font-size: 1.1rem;
    }

    .timeline-company {
        color: var(--gray);
        font-size: 1rem;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .timeline-location {
        color: var(--secondary);
        font-size: 0.9rem;
        display: flex;
        align-items: center;
    }

    .timeline-description {
        color: var(--gray);
        line-height: 1.8;
    }

    .timeline-description ul {
        padding-left: 1.5rem;
        margin-bottom: 0;
    }

    .timeline-description li {
        margin-bottom: 0.5rem;
        position: relative;
    }

    .timeline-description li::marker {
        color: var(--primary);
    }

    /* Skills List */
    .skills-list {
        list-style: none;
        padding: 0;
    }

    .skills-list li {
        display: flex;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid var(--gray-light);
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .skills-list li:hover {
        background: var(--light);
        padding-left: 1rem;
        border-radius: 10px;
    }

    .skills-list li:last-child {
        border-bottom: none;
    }

    .skill-level {
        margin-left: auto;
        background: var(--gradient-success);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        box-shadow: 0 4px 15px rgba(76, 201, 240, 0.3);
    }

    /* Achievement & Project Cards */
    .achievement-card {
        display: flex;
        align-items: center;
        padding: 1.5rem;
        background: white;
        border-radius: 20px;
        box-shadow: var(--shadow);
        border-left: 4px solid var(--accent);
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }

    .achievement-card:hover {
        transform: translateY(-3px);
        box-shadow: var(--shadow-lg);
    }

    .achievement-icon {
        font-size: 1.8rem;
        color: var(--accent);
        margin-right: 1.25rem;
        width: 50px;
        flex-shrink: 0;
    }

    .project-card {
        background: white;
        padding: 2rem;
        border-radius: 20px;
        text-align: center;
        height: 100%;
        box-shadow: var(--shadow);
        border: 1px solid var(--gray-light);
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .project-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--gradient-primary);
    }

    .project-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-lg);
    }

    .project-icon {
        width: 70px;
        height: 70px;
        background: var(--gradient-primary);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        color: white;
        font-size: 1.8rem;
        box-shadow: 0 8px 25px rgba(67, 97, 238, 0.3);
    }

    /* Animations */
    @keyframes float {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }

    /* Custom Colors */
    .text-orange {
        color: #ff6b35 !important;
    }

    .text-purple {
        color: #8338ec !important;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .cv-container {
            margin: 1rem;
            border-radius: 20px;
        }
        
        .cv-sidebar {
            width: 340px;
        }
    }

    @media (max-width: 992px) {
        .cv-container {
            flex-direction: column;
            margin: 0;
            border-radius: 0;
            min-height: 100vh;
        }
        
        .cv-sidebar {
            width: 100%;
            padding: 2rem;
        }
        
        .cv-main-content {
            padding: 2rem;
        }
        
        .profile-frame {
            width: 160px;
            height: 160px;
        }
        
        .timeline {
            padding-left: 2rem;
        }
        
        .timeline-marker {
            left: -2.2rem;
        }
    }

    @media (max-width: 768px) {
        .cv-sidebar,
        .cv-main-content {
            padding: 1.5rem;
        }
        
        .section-header {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }
        
        .section-icon {
            margin-right: 0;
        }
        
        .timeline-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .timeline-period {
            align-self: flex-start;
        }
        
        .personal-info-item {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }
        
        .personal-info-icon {
            margin-right: 0;
        }
    }

    @media print {
        .no-print {
            display: none !important;
        }
        
        .cv-container {
            box-shadow: none;
            margin: 0;
            border-radius: 0;
        }
        
        .cv-sidebar {
            background: #4361ee !important;
        }
        
        .cv-main-content {
            padding: 2rem;
        }
    }
</style>