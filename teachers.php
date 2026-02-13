<?php include 'includes/header.php'; ?>

<!-- Breadcrumb Header -->
<section class="bg-slate-50 py-20 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1 class="text-4xl lg:text-5xl font-black text-dark mb-4" data-aos="fade-up">Our Teachers</h1>
        <div class="flex justify-center items-center gap-2 text-slate-400 font-bold" data-aos="fade-up" data-aos-delay="100">
            <a href="index.php" class="hover:text-primary transition-colors">Home</a>
            <i class="fa fa-chevron-right text-[10px]"></i>
            <span class="text-dark">Teachers</span>
        </div>
    </div>
</section>

<!-- Teachers Grid -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-12 gap-y-20">
            <?php foreach($teachers as $teacher): ?>
                <?php include 'components/teacher-card.php'; ?>
            <?php endforeach; ?>
            
            <!-- Mocking extra teachers -->
            <?php foreach($teachers as $teacher): ?>
                <?php $teacher['id'] += 10; include 'components/teacher-card.php'; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-24 bg-primary relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 text-center relative z-10" data-aos="zoom-in">
        <h2 class="text-4xl lg:text-5xl font-black text-white mb-8">Want to Join Our Team?</h2>
        <p class="text-white text-lg opacity-90 mb-12 max-w-2xl mx-auto">
            We are always looking for passionate educators to join our global family and inspire the next generation.
        </p>
        <a href="contact.php" class="bg-dark text-white px-12 py-5 rounded-full font-bold text-lg hover:bg-slate-900 transition-all shadow-2xl">Apply Now</a>
    </div>
    <div class="absolute -top-20 -left-20 w-80 h-80 bg-white opacity-5 rounded-full"></div>
    <div class="absolute -bottom-20 -right-20 w-80 h-80 bg-white opacity-5 rounded-full"></div>
</section>

<?php include 'includes/footer.php'; ?>
