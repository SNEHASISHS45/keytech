<?php include 'includes/header.php'; ?>

<!-- Breadcrumb Header -->
<section class="bg-slate-50 py-20 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1 class="text-4xl lg:text-5xl font-black text-dark mb-4" data-aos="fade-up">Our Classes</h1>
        <div class="flex justify-center items-center gap-2 text-slate-400 font-bold" data-aos="fade-up" data-aos-delay="100">
            <a href="index.php" class="hover:text-primary transition-colors">Home</a>
            <i class="fa fa-chevron-right text-[10px]"></i>
            <span class="text-dark">Classes</span>
        </div>
    </div>
</section>

<!-- Classes Grid -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <!-- Filter Mockup -->
        <div class="flex flex-wrap justify-center gap-4 mb-16" data-aos="fade-up">
            <button class="bg-primary text-white px-8 py-3 rounded-full font-bold shadow-lg shadow-orange-100">All Categories</button>
            <button class="bg-slate-50 text-dark px-8 py-3 rounded-full font-bold hover:bg-orange-50 hover:text-primary transition-all">Painting</button>
            <button class="bg-slate-50 text-dark px-8 py-3 rounded-full font-bold hover:bg-orange-50 hover:text-primary transition-all">Science</button>
            <button class="bg-slate-50 text-dark px-8 py-3 rounded-full font-bold hover:bg-orange-50 hover:text-primary transition-all">Mathematics</button>
            <button class="bg-slate-50 text-dark px-8 py-3 rounded-full font-bold hover:bg-orange-50 hover:text-primary transition-all">Language</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php foreach($classes as $class): ?>
                <?php include 'components/class-card.php'; ?>
            <?php endforeach; ?>
            
            <!-- Extra classes to fill the grid if needed -->
            <?php 
            // Mocking extra items for UI demonstration
            $extra_classes = $classes; 
            foreach($extra_classes as $class): 
                $class['id'] += 10;
            ?>
                <?php include 'components/class-card.php'; ?>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <div class="mt-20 flex justify-center items-center gap-3" data-aos="fade-up">
            <a href="#" class="w-12 h-12 rounded-full border border-slate-200 flex items-center justify-center text-slate-400 hover:text-primary hover:border-primary transition-all"><i class="fa fa-chevron-left"></i></a>
            <a href="#" class="w-12 h-12 rounded-full bg-primary text-white flex items-center justify-center font-bold shadow-lg shadow-orange-100">1</a>
            <a href="#" class="w-12 h-12 rounded-full border border-slate-200 flex items-center justify-center text-dark font-bold hover:text-primary hover:border-primary transition-all text-slate-400">2</a>
            <a href="#" class="w-12 h-12 rounded-full border border-slate-200 flex items-center justify-center text-dark font-bold hover:text-primary hover:border-primary transition-all text-slate-400">3</a>
            <a href="#" class="w-12 h-12 rounded-full border border-slate-200 flex items-center justify-center text-slate-400 hover:text-primary hover:border-primary transition-all"><i class="fa fa-chevron-right"></i></a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
