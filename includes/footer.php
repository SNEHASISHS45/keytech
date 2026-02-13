</main>
<!-- Footer -->
<footer class="bg-dark text-white mt-40 relative">
    
    <!-- Newsletter CTA (Overlapping) -->
    <div class="max-w-5xl mx-auto px-6 relative -top-20">
        <div class="bg-primary rounded-3xl p-8 md:p-12 flex flex-col md:flex-row items-center justify-between gap-8 shadow-2xl shadow-orange-200" data-aos="fade-up">
            <div class="text-center md:text-left">
                <h3 class="text-2xl md:text-3xl font-extrabold mb-2">Join Our Newsletter</h3>
                <p class="text-orange-100 opacity-90">Subscribe to get the latest updates and educational tips.</p>
            </div>
            <form class="w-full md:w-auto flex flex-col sm:flex-row gap-4">
                <input type="email" placeholder="Your Email Address" class="px-6 py-4 rounded-full text-dark w-full sm:min-w-[300px] outline-none focus:ring-4 focus:ring-orange-300">
                <button type="submit" class="bg-dark text-white px-8 py-4 rounded-full font-bold hover:bg-slate-900 transition-all shadow-lg">Subscribe</button>
            </form>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 pb-12 pt-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            <!-- Brand -->
            <div data-aos="fade-right">
                <a href="index.php" class="text-3xl font-extrabold text-white flex items-center gap-2 mb-6">
                    <span class="bg-primary text-white w-10 h-10 flex items-center justify-center rounded-lg italic">K</span>
                    KeyTech
                </a>
                <p class="text-slate-400 mb-8 leading-relaxed">
                    At KeyTech, we transform passions into professions. Join our global community of music lovers and learn from the best.
                </p>
                <div class="flex gap-4">
                    <a href="#" class="w-10 h-10 rounded-full border border-slate-700 flex items-center justify-center hover:bg-primary hover:border-primary transition-all"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="w-10 h-10 rounded-full border border-slate-700 flex items-center justify-center hover:bg-primary hover:border-primary transition-all"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="w-10 h-10 rounded-full border border-slate-700 flex items-center justify-center hover:bg-primary hover:border-primary transition-all"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <!-- Links -->
            <div data-aos="fade-up" data-aos-delay="100">
                <h4 class="text-xl font-bold mb-8">Useful Links</h4>
                <ul class="space-y-4 text-slate-400">
                    <li><a href="about.php" class="hover:text-primary transition-colors">Our Story</a></li>
                    <li><a href="classes.php" class="hover:text-primary transition-colors">Popular Classes</a></li>
                    <li><a href="teachers.php" class="hover:text-primary transition-colors">Qualified Teachers</a></li>
                    <li><a href="events.php" class="hover:text-primary transition-colors">Latest Events</a></li>
                    <li><a href="contact.php" class="hover:text-primary transition-colors">Contact Us</a></li>
                </ul>
            </div>

            <!-- Categories -->
            <div data-aos="fade-up" data-aos-delay="200">
                <h4 class="text-xl font-bold mb-8">Flexible Courses</h4>
                <ul class="space-y-4 text-slate-400">
                    <li><a href="#" class="hover:text-primary transition-colors">English Speaking</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Mental Mathematics</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Graphic Design</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Web Development</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Digital Marketing</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div data-aos="fade-left" data-aos-delay="300">
                <h4 class="text-xl font-bold mb-8">Contact Info</h4>
                <ul class="space-y-4 text-slate-400">
                    <li class="flex gap-4">
                        <i class="fa fa-map-marker-alt text-primary mt-1"></i>
                        <span><?php echo $site_info['address']; ?></span>
                    </li>
                    <li class="flex gap-4">
                        <i class="fa fa-phone text-primary mt-1"></i>
                        <span><?php echo $site_info['phone']; ?></span>
                    </li>
                    <li class="flex gap-4">
                        <i class="fa fa-envelope text-primary mt-1"></i>
                        <span><?php echo $site_info['email']; ?></span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="border-t border-slate-800 mt-20 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-slate-500 text-sm">
            <p>© 2025 KeyTech A School of Music. All rights reserved.</p>
            <div class="flex gap-8">
                <a href="#" class="hover:text-white">Privacy Policy</a>
                <a href="#" class="hover:text-white">Terms of Use</a>
            </div>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 800,
        once: true,
        offset: 100
    });

    // Mobile Menu Toggle
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });
</script>
</body>
</html>
