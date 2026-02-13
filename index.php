<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section id="hero" class="relative bg-slate-900 pt-32 pb-20 overflow-hidden min-h-[70vh] flex items-center text-white">
    <!-- WebGL Background -->
    <div id="vanta-canvas"></div>
    
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center hero-content">
        <div class="gsap-hero-left">
            <h5 class="text-primary font-bold tracking-widest uppercase mb-4">A School of Music</h5>
            <h1 class="text-5xl lg:text-7xl font-black text-white leading-tight mb-8">
                Transform Your <span class="text-primary">Passion</span> into Profession
            </h1>
            <p class="text-lg text-slate-300 mb-10 leading-relaxed max-w-xl">
                Join 1-on-1 live music lessons with Trinity Certified tutors. Holistic growth, musical excellence, and fostering creativity for learners worldwide.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 mb-12">
                <a href="classes.php" class="bg-primary text-white text-center px-10 py-5 rounded-full font-bold text-lg hover:bg-orange-600 transition-all transform hover:-translate-y-1 shadow-xl shadow-orange-200">
                    Explore Classes
                </a>
                <a href="about.php" class="bg-white text-dark text-center px-10 py-5 rounded-full font-bold text-lg hover:bg-slate-50 transition-all transform hover:-translate-y-1 border border-slate-200">
                    Watch Video <i class="fa fa-play ml-2 text-xs"></i>
                </a>
            </div>
            <!-- Trust badges/Search -->
            <div class="bg-white p-4 rounded-3xl shadow-lg border border-slate-100 flex items-center gap-6 max-w-lg">
                <div class="flex -space-x-3">
                    <img class="inline-block h-10 w-10 rounded-full ring-2 ring-white" src="https://images.unsplash.com/photo-1491528323818-fdd1faba62cc?q=80&w=100" alt="">
                    <img class="inline-block h-10 w-10 rounded-full ring-2 ring-white" src="https://images.unsplash.com/photo-1550525811-e5869dd03032?q=80&w=100" alt="">
                    <img class="inline-block h-10 w-10 rounded-full ring-2 ring-white" src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=100" alt="">
                </div>
                <div class="text-sm font-bold border-l border-slate-100 pl-6">
                    <span class="text-dark block">2k+ Happy Students</span>
                    <span class="text-slate-400 block font-medium">Joined this month</span>
                </div>
            </div>
        </div>
        <div class="relative gsap-hero-right">
            <div class="relative z-10 rounded-[3rem] overflow-hidden shadow-2xl skew-y-1 transform hover:skew-y-0 transition-transform duration-700">
                <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=1200" alt="Students" class="w-full">
            </div>
            <!-- Decorative blobs -->
            <div class="absolute -top-10 -right-10 w-40 h-40 bg-orange-100 rounded-full mix-blend-multiply filter blur-2xl opacity-70 animate-pulse"></div>
            <div class="absolute -bottom-10 -left-10 w-60 h-60 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-60"></div>
        </div>
    </div>
</section>

<!-- Features Info Cards -->
<section class="py-16 bg-white relative -mt-10 z-20">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-10">
        <div class="p-10 rounded-[2.5rem] bg-orange-50 border border-orange-100 hover:shadow-2xl hover:shadow-orange-100 transition-all group" data-aos="fade-up">
            <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-primary text-3xl mb-8 group-hover:scale-110 transition-transform shadow-sm">
                <i class="fa fa-book-open"></i>
            </div>
            <h3 class="text-2xl font-black mb-4">Adaptive Learning</h3>
            <p class="text-slate-500 leading-relaxed mb-6">Customized curriculum matching your pace and interests for faster progress.</p>
            <a href="#" class="text-dark font-bold border-b-2 border-primary">Read More</a>
        </div>
        <div class="p-10 rounded-[2.5rem] bg-blue-50 border border-blue-100 hover:shadow-2xl hover:shadow-blue-100 transition-all group" data-aos="fade-up" data-aos-delay="100">
            <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-blue-500 text-3xl mb-8 group-hover:scale-110 transition-transform shadow-sm">
                <i class="fa fa-user-tie"></i>
            </div>
            <h3 class="text-2xl font-black mb-4">Social Media Exposure</h3>
            <p class="text-slate-500 leading-relaxed mb-6">Get featured on our social platforms to showcase your musical talent globally.</p>
            <a href="#" class="text-dark font-bold border-b-2 border-blue-500">Read More</a>
        </div>
        <div class="p-10 rounded-[2.5rem] bg-green-50 border border-green-100 hover:shadow-2xl hover:shadow-green-100 transition-all group" data-aos="fade-up" data-aos-delay="200">
            <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-green-500 text-3xl mb-8 group-hover:scale-110 transition-transform shadow-sm">
                <i class="fa fa-certificate"></i>
            </div>
            <h3 class="text-2xl font-black mb-4">Get Certificate</h3>
            <p class="text-slate-500 leading-relaxed mb-6">Mauris amet scelerisque enim non faucibus scelerisque sed purus.</p>
            <a href="#" class="text-dark font-bold border-b-2 border-green-500">Read More</a>
        </div>
    </div>
</section>

<!-- Classes Grid -->
<section class="py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-up">
            <h5 class="text-primary font-bold tracking-widest uppercase mb-4">Popular Classes</h5>
            <h2 class="text-4xl lg:text-5xl font-black text-dark mb-6">Explore Our Class</h2>
            <p class="text-slate-500 max-w-2xl mx-auto leading-relaxed">
                Mauris amet scelerisque enim non faucibus scelerisque sed purus. Lorem ipsum dolor sit amet, consectetur adipiscing elit.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php foreach($classes as $class): ?>
                <?php include 'components/class-card.php'; ?>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-16" data-aos="fade-up">
            <a href="classes.php" class="inline-flex items-center gap-2 font-black text-dark hover:text-primary transition-colors text-lg">
                Find Out More <i class="fa fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

<!-- Statistics -->
<section class="py-24 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-20 items-center">
        <div class="relative" data-aos="fade-right">
            <img src="https://images.unsplash.com/photo-1543269664-56d93c1b41a6?q=80&w=1000" alt="Learning" class="rounded-[3rem] shadow-2xl relative z-10">
            <div class="absolute -top-10 -left-10 bg-primary text-white p-10 rounded-[2rem] shadow-xl z-20 hidden md:block">
                <span class="text-5xl font-black block mb-2">15+</span>
                <span class="font-bold uppercase tracking-widest">Years of Exp.</span>
            </div>
        </div>
        <div data-aos="fade-left">
            <h2 class="text-4xl lg:text-5xl font-black text-dark mb-8 leading-tight">Holistic Growth <br> Through Music</h2>
            <p class="text-slate-500 mb-12 leading-relaxed text-lg">
                At KeyTech, we focus on developing not just musicians, but world-class artists through dedicated mentorship and structured learning models.
            </p>
            <div class="grid grid-cols-2 gap-8">
                <div>
                    <span class="text-4xl font-black text-primary block mb-2">500+</span>
                    <span class="text-dark font-bold uppercase tracking-widest">Online Learners</span>
                </div>
                <div>
                    <span class="text-4xl font-black text-primary block mb-2">50+</span>
                    <span class="text-dark font-bold uppercase tracking-widest">Classes</span>
                </div>
                <div>
                    <span class="text-4xl font-black text-primary block mb-2">12+</span>
                    <span class="text-dark font-bold uppercase tracking-widest">Countries</span>
                </div>
                <div>
                    <span class="text-4xl font-black text-primary block mb-2">100%</span>
                    <span class="text-dark font-bold uppercase tracking-widest">Success</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Teachers -->
<section class="py-24 bg-white border-y border-slate-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-up">
            <h5 class="text-primary font-bold tracking-widest uppercase mb-4">Our Teachers</h5>
            <h2 class="text-4xl lg:text-5xl font-black text-dark mb-6">Meet Our Instructors</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12">
            <?php foreach($teachers as $teacher): ?>
                <?php include 'components/teacher-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Events -->
<section class="py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8">
            <div data-aos="fade-right">
                <h5 class="text-primary font-bold tracking-widest uppercase mb-4">Upcoming Events</h5>
                <h2 class="text-4xl lg:text-5xl font-black text-dark">Join Our Events</h2>
            </div>
            <a href="events.php" class="bg-white px-8 py-4 rounded-full font-bold shadow-sm hover:shadow-lg transition-all border border-slate-200" data-aos="fade-left">
                View All Events
            </a>
        </div>
        <div class="max-w-4xl mx-auto">
            <?php foreach($events as $event): ?>
                <?php include 'components/event-row.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Blog Section -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16" data-aos="fade-up">
            <h5 class="text-primary font-bold tracking-widest uppercase mb-4">Our Media</h5>
            <h2 class="text-4xl lg:text-5xl font-black text-dark mb-6">Latest News</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php foreach($blog_posts as $post): ?>
                <?php include 'components/blog-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script>
    // Initialize Vanta.js NET
    VANTA.NET({
        el: "#vanta-canvas",
        mouseControls: true,
        touchControls: true,
        gyroControls: false,
        minHeight: 200.00,
        minWidth: 200.00,
        scale: 1.00,
        scaleMobile: 1.00,
        color: 0xf97316,
        backgroundColor: 0x0f172a,
        points: 12.00,
        maxDistance: 24.00,
        spacing: 16.00
    });

    // GSAP Animations
    window.addEventListener('DOMContentLoaded', () => {
        // Hero Entrance
        const tl = gsap.timeline({ defaults: { ease: "power4.out" } });
        
        tl.from(".gsap-hero-left h5", { y: -20, opacity: 0, duration: 1 })
          .from(".gsap-hero-left h1", { y: 30, opacity: 0, duration: 1 }, "-=0.6")
          .from(".gsap-hero-left p", { y: 20, opacity: 0, duration: 1 }, "-=0.7")
          .from(".gsap-hero-left .flex", { y: 20, opacity: 0, duration: 1 }, "-=0.8")
          .from(".gsap-hero-left .bg-white", { scale: 0.8, opacity: 0, duration: 1 }, "-=0.9")
          .from(".gsap-hero-right", { x: 50, opacity: 0, duration: 1.5, scale: 0.9 }, "-=1.2");

        // ScrollTrigger for Sections
        gsap.registerPlugin(ScrollTrigger);

        // Feature Cards staggered reveal
        gsap.from(".py-20 .rounded-\\[2\\.5rem\\]", {
            scrollTrigger: {
                trigger: ".py-20",
                start: "top 80%",
            },
            y: 50,
            opacity: 0,
            duration: 1,
            stagger: 0.2
        });

        // Floating Animation for images
        gsap.to(".gsap-hero-right img", {
            y: 20,
            duration: 2,
            repeat: -1,
            yoyo: true,
            ease: "sine.inOut"
        });
    });
</script>
