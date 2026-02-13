<div class="bg-white rounded-3xl overflow-hidden group border border-slate-50 shadow-sm hover:shadow-xl transition-all" data-aos="fade-up">
    <div class="relative overflow-hidden h-56">
        <img src="<?php echo $post['image']; ?>" alt="<?php echo $post['title']; ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        <div class="absolute bottom-4 left-4 bg-white/90 backdrop-blur px-4 py-1.5 rounded-full text-xs font-bold text-dark flex items-center gap-2">
            <i class="fa fa-calendar-alt text-primary"></i> <?php echo $post['date']; ?>
        </div>
    </div>
    <div class="p-8">
        <h3 class="text-xl font-extrabold mb-4 leading-tight group-hover:text-primary transition-colors">
            <a href="blog.php"><?php echo $post['title']; ?></a>
        </h3>
        <p class="text-slate-500 text-sm leading-relaxed mb-6">
            <?php echo $post['excerpt']; ?>
        </p>
        <a href="blog.php" class="inline-flex items-center text-dark font-bold hover:text-primary transition-colors group/link">
            Read More <i class="fa fa-chevron-right ml-2 text-[10px] group-hover/link:translate-x-1 transition-transform"></i>
        </a>
    </div>
</div>
