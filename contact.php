<?php include 'includes/header.php'; ?>

<!-- Breadcrumb Header -->
<section class="bg-slate-50 py-20 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1 class="text-4xl lg:text-5xl font-black text-dark mb-4" data-aos="fade-up">Contact Us</h1>
        <div class="flex justify-center items-center gap-2 text-slate-400 font-bold" data-aos="fade-up" data-aos-delay="100">
            <a href="index.php" class="hover:text-primary transition-colors">Home</a>
            <i class="fa fa-chevron-right text-[10px]"></i>
            <span class="text-dark">Contact</span>
        </div>
    </div>
</section>

<!-- Contact Info Cards -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-10 mb-24">
        <div class="p-10 rounded-[3rem] bg-orange-50 border border-orange-100 text-center" data-aos="fade-up">
            <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-primary text-2xl mb-8 mx-auto shadow-sm">
                <i class="fa fa-phone-alt"></i>
            </div>
            <h3 class="text-xl font-black mb-4">Phone Number</h3>
            <p class="text-slate-500 font-bold"><?php echo $site_info['phone']; ?></p>
        </div>
        <div class="p-10 rounded-[3rem] bg-blue-50 border border-blue-100 text-center" data-aos="fade-up" data-aos-delay="100">
            <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-blue-500 text-2xl mb-8 mx-auto shadow-sm">
                <i class="fa fa-envelope"></i>
            </div>
            <h3 class="text-xl font-black mb-4">Email Address</h3>
            <p class="text-slate-500 font-bold"><?php echo $site_info['email']; ?></p>
        </div>
        <div class="p-10 rounded-[3rem] bg-green-50 border border-green-100 text-center" data-aos="fade-up" data-aos-delay="200">
            <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-green-500 text-2xl mb-8 mx-auto shadow-sm">
                <i class="fa fa-map-marker-alt"></i>
            </div>
            <h3 class="text-xl font-black mb-4">Office Address</h3>
            <p class="text-slate-500 font-bold"><?php echo $site_info['address']; ?></p>
        </div>
    </div>

    <!-- Contact Form -->
    <div class="max-w-5xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-start">
            <div data-aos="fade-right">
                <h5 class="text-primary font-bold tracking-widest uppercase mb-4">Send Us a Message</h5>
                <h2 class="text-4xl lg:text-5xl font-black text-dark mb-8 leading-tight">We Love to Hear From You</h2>
                <p class="text-slate-500 mb-12 leading-relaxed text-lg">
                    Have questions or feedback? Fill out the form below and our team will get back to you as soon as possible.
                </p>
                <!-- Social links -->
                <div class="flex gap-6">
                    <a href="#" class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center text-xl text-dark hover:bg-primary hover:text-white transition-all"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center text-xl text-dark hover:bg-primary hover:text-white transition-all"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center text-xl text-dark hover:bg-primary hover:text-white transition-all"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <form class="bg-slate-50 p-10 md:p-12 rounded-[3rem] border border-slate-100 shadow-sm" data-aos="fade-left">
                <div class="space-y-6">
                    <div>
                        <input type="text" placeholder="Full Name" class="w-full px-8 py-5 rounded-2xl bg-white border border-slate-100 outline-none focus:ring-4 focus:ring-orange-100 transition-all font-medium">
                    </div>
                    <div>
                        <input type="email" placeholder="Email Address" class="w-full px-8 py-5 rounded-2xl bg-white border border-slate-100 outline-none focus:ring-4 focus:ring-orange-100 transition-all font-medium">
                    </div>
                    <div>
                        <input type="text" placeholder="Subject" class="w-full px-8 py-5 rounded-2xl bg-white border border-slate-100 outline-none focus:ring-4 focus:ring-orange-100 transition-all font-medium">
                    </div>
                    <div>
                        <textarea placeholder="Your Message" rows="5" class="w-full px-8 py-5 rounded-3xl bg-white border border-slate-100 outline-none focus:ring-4 focus:ring-orange-100 transition-all font-medium resize-none"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-primary text-white py-5 rounded-2xl font-bold text-lg hover:bg-orange-600 transition-all transform hover:-translate-y-1 shadow-xl shadow-orange-100">
                        Send Message
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Maps Placeholder -->
<section class="h-[500px] bg-slate-200 mt-24 overflow-hidden relative grayscale">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d193595.25280821873!2d-74.119763973046!3d40.69740344223377!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c24fa5d33f083b%3A0xc80b8f06e177fe62!2sNew%20York%2C%20NY%2C%20USA!5e0!3m2!1sen!2s!4v1625066345678!5m2!1sen!2s" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
</section>

<?php include 'includes/footer.php'; ?>
