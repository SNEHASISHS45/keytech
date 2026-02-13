<div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group border border-slate-100" data-aos="fade-up">
    <div class="relative overflow-hidden h-64">
        <img src="<?php echo $class['image']; ?>" alt="<?php echo $class['title']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
        <div class="absolute top-4 left-4 bg-orange-500 text-white px-4 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
            <?php echo $class['category']; ?>
        </div>
        <div class="absolute bottom-4 right-4 bg-white text-primary px-4 py-1 rounded-full text-lg font-extrabold shadow-lg">
            <?php echo $class['price']; ?>
        </div>
    </div>
    <div class="p-8">
        <div class="flex items-center gap-3 mb-4 text-slate-400 text-sm">
            <span><i class="fa fa-user-graduate text-primary"></i> <?php echo $class['teacher_name']; ?></span>
        </div>
        <h3 class="text-xl font-bold mb-4 group-hover:text-primary transition-colors">
            <a href="class-details.php?id=<?php echo $class['id']; ?>"><?php echo $class['title']; ?></a>
        </h3>
        <p class="text-slate-500 text-sm mb-6 line-clamp-2">
            <?php echo $class['desc']; ?>
        </p>
        <div class="flex items-center justify-between pt-6 border-t border-slate-50">
            <span class="text-xs font-bold text-slate-400 uppercase"><i class="fa fa-calendar-alt mr-2"></i><?php echo $class['schedule']; ?></span>
            <a href="class-details.php?id=<?php echo $class['id']; ?>" class="text-primary font-bold inline-flex items-center group-hover:gap-2 transition-all">
                Details <i class="fa fa-arrow-right ml-2 text-xs"></i>
            </a>
        </div>
    </div>
</div>
