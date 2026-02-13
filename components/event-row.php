<div class="flex flex-col md:flex-row items-center gap-8 bg-white p-6 rounded-3xl group hover:shadow-xl transition-all border border-slate-50 mb-6" data-aos="fade-up">
    <div class="flex flex-col items-center justify-center bg-orange-50 w-24 h-24 rounded-2xl shrink-0 group-hover:bg-primary transition-colors tracking-tighter">
        <span class="text-3xl font-black text-primary group-hover:text-white"><?php echo $event['date_day']; ?></span>
        <span class="text-xs font-bold text-orange-400 uppercase group-hover:text-white"><?php echo $event['date_month']; ?></span>
    </div>
    <div class="flex-grow text-center md:text-left">
        <div class="flex flex-wrap justify-center md:justify-start gap-4 text-xs font-bold text-slate-400 uppercase mb-2">
            <span><i class="fa fa-clock text-primary mr-2"></i><?php echo $event['time']; ?></span>
            <span><i class="fa fa-map-marker-alt text-primary mr-2"></i><?php echo $event['location']; ?></span>
        </div>
        <h3 class="text-xl font-extrabold group-hover:text-primary transition-colors"><?php echo $event['title']; ?></h3>
    </div>
    <div class="shrink-0 flex items-center gap-6">
        <span class="text-2xl font-black text-dark"><?php echo $event['price']; ?></span>
        <a href="#" class="bg-dark text-white w-12 h-12 flex items-center justify-center rounded-full hover:bg-primary transition-all shadow-lg">
            <i class="fa fa-arrow-right"></i>
        </a>
    </div>
</div>
