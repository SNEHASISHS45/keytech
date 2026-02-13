<?php
require_once __DIR__ . '/../data.php';
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $site_info['full_name']; ?> - Learn Music Online</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Join 1-on-1 live music lessons with Trinity Certified tutors at KeyTech A School of Music. Book a Free Trial today! Available in India, USA, UK & UAE.">
    <meta name="keywords" content="Music School, Piano lessons, Guitar lessons, Trinity Certified, Music tutors, Online music school, KeyTech, Bollywood Music, Singing classes">
    <meta name="author" content="KeyTech A School of Music">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://keytechmusicschool.com/">
    <meta property="og:title" content="KeyTech A School of Music">
    <meta property="og:description" content="Join 1-on-1 live music lessons with Trinity Certified tutors. Book a Free Trial today!">
    <meta property="og:image" content="https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?q=80&w=1200">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:title" content="KeyTech A School of Music">
    <meta property="twitter:description" content="Join 1-on-1 live music lessons with Trinity Certified tutors.">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#f97316',
                        dark: '#1e293b',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Nunito', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Animation Libraries -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r121/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vanta@latest/dist/vanta.net.min.js"></script>
    
    <style>
        body { font-family: 'Inter', sans-serif; color: #1e293b; background-color: #fff; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Nunito', sans-serif; font-weight: 700; }
        .nav-link.active { color: #f97316; font-weight: 700; }
        .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(8px); }
        #vanta-canvas { position: absolute; inset: 0; z-index: 0; opacity: 0.2; }
        .hero-content { position: relative; z-index: 10; }
    </style>
</head>
<body class="bg-slate-50 overflow-x-hidden">

<!-- Top Bar -->
<div class="bg-dark text-white py-2 hidden lg:block">
    <div class="max-w-7xl mx-auto px-6 flex justify-between items-center text-sm">
        <div class="flex gap-6">
            <span><i class="fa fa-phone text-primary mr-2"></i> <?php echo $site_info['phone']; ?></span>
            <span><i class="fa fa-clock text-primary mr-2"></i> <?php echo $site_info['hours']; ?></span>
            <span><i class="fa fa-map-marker-alt text-primary mr-2"></i> <?php echo $site_info['address']; ?></span>
        </div>
        <div class="flex gap-4">
            <a href="<?php echo $site_info['social']['facebook']; ?>" class="hover:text-primary transition-colors"><i class="fab fa-facebook-f"></i></a>
            <a href="<?php echo $site_info['social']['twitter']; ?>" class="hover:text-primary transition-colors"><i class="fab fa-twitter"></i></a>
            <a href="<?php echo $site_info['social']['linkedin']; ?>" class="hover:text-primary transition-colors"><i class="fab fa-linkedin-in"></i></a>
        </div>
    </div>
</div>

<!-- Header / Navbar -->
<header class="sticky top-0 z-50 glass border-b border-slate-200">
    <nav class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="index.php" class="text-3xl font-extrabold text-dark flex items-center gap-2">
            <span class="bg-primary text-white w-10 h-10 flex items-center justify-center rounded-lg italic">K</span>
            KeyTech
        </a>
        
        <!-- Desktop Menu -->
        <div class="hidden md:flex items-center gap-8">
            <a href="index.php" class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?> hover:text-primary transition-colors">Home</a>
            <a href="about.php" class="nav-link <?php echo $current_page == 'about.php' ? 'active' : ''; ?> hover:text-primary transition-colors">About</a>
            <a href="classes.php" class="nav-link <?php echo ($current_page == 'classes.php' || $current_page == 'class-details.php') ? 'active' : ''; ?> hover:text-primary transition-colors">Classes</a>
            <a href="teachers.php" class="nav-link <?php echo ($current_page == 'teachers.php' || $current_page == 'teacher-details.php') ? 'active' : ''; ?> hover:text-primary transition-colors">Teachers</a>
            <a href="events.php" class="nav-link <?php echo $current_page == 'events.php' ? 'active' : ''; ?> hover:text-primary transition-colors">Events</a>
            <a href="blog.php" class="nav-link <?php echo $current_page == 'blog.php' ? 'active' : ''; ?> hover:text-primary transition-colors">Blog</a>
            <a href="contact.php" class="nav-link <?php echo $current_page == 'contact.php' ? 'active' : ''; ?> hover:text-primary transition-colors">Contact</a>
            
            <a href="contact.php" class="bg-primary text-white px-6 py-2.5 rounded-full font-bold hover:bg-orange-600 transition-all transform hover:-translate-y-0.5 shadow-lg shadow-orange-200">
                Enroll Now
            </a>
        </div>
        
        <!-- Mobile Menu Toggle -->
        <button class="md:hidden text-2xl text-dark" id="mobile-menu-btn">
            <i class="fa fa-bars"></i>
        </button>
    </nav>
    
    <!-- Mobile Menu -->
    <div class="hidden md:hidden bg-white w-full border-b border-slate-200" id="mobile-menu">
        <div class="flex flex-col p-6 gap-4">
            <a href="index.php" class="nav-link py-2 border-b border-slate-50 active">Home</a>
            <a href="about.php" class="nav-link py-2 border-b border-slate-50">About</a>
            <a href="classes.php" class="nav-link py-2 border-b border-slate-50">Classes</a>
            <a href="teachers.php" class="nav-link py-2 border-b border-slate-50">Teachers</a>
            <a href="events.php" class="nav-link py-2 border-b border-slate-50">Events</a>
            <a href="blog.php" class="nav-link py-2 border-b border-slate-50">Blog</a>
            <a href="contact.php" class="nav-link py-2">Contact</a>
        </div>
    </div>
</header>
<main>
