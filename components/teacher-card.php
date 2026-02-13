<div class="group text-center" data-aos="zoom-in">
    <div class="relative inline-block mb-6">
        <div class="w-48 h-48 rounded-full overflow-hidden border-4 border-white shadow-xl relative z-10 mx-auto">
            <img src="<?php echo $teacher['image']; ?>" alt="<?php echo $teacher['name']; ?>" class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-110 transition-all duration-500">
        </div>
        <!-- Decorative shape -->
        <div class="absolute -bottom-2 -right-2 w-48 h-48 bg-orange-100 rounded-full -z-0 group-hover:translate-x-2 group-hover:translate-y-2 transition-transform"></div>
    </div>
    <h3 class="text-xl font-bold mb-1 group-hover:text-primary transition-colors"><?php echo $teacher['name']; ?></h3>
    <p class="text-slate-400 text-sm font-medium mb-4"><?php echo $teacher['role']; ?></p>
    <div class="flex justify-center gap-4 opacity-0 group-hover:opacity-100 transition-opacity">
        <a href="#" class="text-slate-400 hover:text-primary transition-colors"><i class="fab fa-facebook-f"></i></a>
        <a href="#" class="text-slate-400 hover:text-primary transition-colors"><i class="fab fa-twitter"></i></a>
        <a href="#" class="text-slate-400 hover:text-primary transition-colors"><i class="fab fa-linkedin-in"></i></a>
    </div>
</div>
