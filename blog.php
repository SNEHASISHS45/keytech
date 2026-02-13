<?php include 'includes/header.php'; ?>

<!-- Breadcrumb Header -->
<section class="bg-slate-50 py-20 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1 class="text-4xl lg:text-5xl font-black text-dark mb-4" data-aos="fade-up">Our Blog & News</h1>
        <div class="flex justify-center items-center gap-2 text-slate-400 font-bold" data-aos="fade-up" data-aos-delay="100">
            <a href="index.php" class="hover:text-primary transition-colors">Home</a>
            <i class="fa fa-chevron-right text-[10px]"></i>
            <span class="text-dark">Blog</span>
        </div>
    </div>
</section>

<!-- Blog Grid -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            <?php foreach($blog_posts as $post): ?>
                <?php include 'components/blog-card.php'; ?>
            <?php endforeach; ?>
            
            <!-- Mocking more posts -->
            <?php foreach($blog_posts as $post): ?>
                <?php $post['id'] += 10; include 'components/blog-card.php'; ?>
            <?php endforeach; ?>
        </div>

        <!-- Pagination -->
        <div class="mt-20 flex justify-center items-center gap-3" data-aos="fade-up">
            <a href="#" class="w-12 h-12 rounded-full border border-slate-200 flex items-center justify-center text-slate-400"><i class="fa fa-chevron-left"></i></a>
            <a href="#" class="w-12 h-12 rounded-full bg-primary text-white flex items-center justify-center font-bold shadow-lg">1</a>
            <a href="#" class="w-12 h-12 rounded-full border border-slate-200 flex items-center justify-center text-dark font-bold hover:text-primary hover:border-primary transition-all">2</a>
            <a href="#" class="w-12 h-12 rounded-full border border-slate-200 flex items-center justify-center text-slate-400"><i class="fa fa-chevron-right"></i></a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
