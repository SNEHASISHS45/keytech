<?php 
include 'includes/header.php'; 

// Fetch class by ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$class = null;
foreach ($classes as $c) {
    if ($c['id'] == $id % 10 || $c['id'] == $id) { // Simple logic to handle mocked IDs too
        $class = $c;
        break;
    }
}

if (!$class) $class = $classes[0];
?>

<!-- Class Detail Header -->
<section class="bg-slate-50 py-24 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div data-aos="fade-right">
                <div class="bg-primary text-white px-6 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest inline-block mb-6">
                    <?php echo $class['category']; ?>
                </div>
                <h1 class="text-4xl lg:text-6xl font-black text-dark mb-8 leading-tight"><?php echo $class['title']; ?></h1>
                <div class="flex flex-wrap gap-8 text-dark font-bold">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-primary shadow-sm border border-slate-100">
                            <i class="fa fa-user-graduate"></i>
                        </div>
                        <div>
                            <span class="text-slate-400 text-xs block uppercase">Teacher</span>
                            <?php echo $class['teacher_name']; ?>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-primary shadow-sm border border-slate-100">
                            <i class="fa fa-calendar-alt"></i>
                        </div>
                        <div>
                            <span class="text-slate-400 text-xs block uppercase">Schedule</span>
                            <?php echo $class['schedule']; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="relative" data-aos="fade-left">
                <img src="<?php echo $class['image']; ?>" alt="<?php echo $class['title']; ?>" class="rounded-[3rem] shadow-2xl w-full">
                <div class="absolute -bottom-8 -right-8 bg-white p-8 rounded-[2rem] shadow-2xl border border-slate-50 hidden md:block">
                    <span class="text-slate-400 text-sm block font-bold mb-1 uppercase">Price</span>
                    <span class="text-4xl font-black text-primary"><?php echo $class['price']; ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Class Content -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-3 gap-16">
        <!-- Main Content -->
        <div class="lg:col-span-2" data-aos="fade-up">
            <h2 class="text-3xl font-black text-dark mb-8">Course Description</h2>
            <p class="text-slate-500 text-lg leading-relaxed mb-8">
                <?php echo $class['desc']; ?> 
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam at dignissim nunc, id maximus ex. Etiam nec ante dignissim, dignissim ante vitae, interdum ante. 
            </p>
            <p class="text-slate-500 text-lg leading-relaxed mb-12">
                Vestibulum quis velit sed nibh iaculis accumsan. Pellentesque eget condimentum urna, at interdum libero. Integer nec placerat libero. Quisque nec enim scelerisque, faucibus ex ac, varius nisi.
            </p>
            
            <h3 class="text-2xl font-black text-dark mb-6">What You'll Learn</h3>
            <ul class="space-y-4 mb-12">
                <?php for($i=1; $i<=4; $i++): ?>
                <li class="flex items-start gap-4 text-slate-600">
                    <i class="fa fa-check-circle text-primary mt-1"></i>
                    <span>High quality educational content focused on practical application and core theories for <?php echo $class['category']; ?>.</span>
                </li>
                <?php endfor; ?>
            </ul>

            <h3 class="text-2xl font-black text-dark mb-6">Class Curriculum</h3>
            <div class="space-y-4">
                <?php for($i=1; $i<=3; $i++): ?>
                <div class="border border-slate-100 rounded-2xl p-6 hover:border-primary transition-all group">
                    <div class="flex justify-between items-center cursor-pointer">
                        <h4 class="font-bold text-dark group-hover:text-primary">Chapter <?php echo $i; ?>: Introduction to Subject</h4>
                        <i class="fa fa-plus text-xs text-slate-300"></i>
                    </div>
                </div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-10" data-aos="fade-left">
            <div class="bg-slate-50 p-10 rounded-[2.5rem] border border-slate-100">
                <h3 class="text-2xl font-black text-dark mb-8">Class Features</h3>
                <ul class="space-y-6">
                    <li class="flex justify-between items-center text-sm">
                        <span class="text-slate-400 font-bold uppercase">Duration</span>
                        <span class="text-dark font-black">10 Weeks</span>
                    </li>
                    <li class="flex justify-between items-center text-sm border-t border-slate-200 pt-6">
                        <span class="text-slate-400 font-bold uppercase">Lectures</span>
                        <span class="text-dark font-black">30 Units</span>
                    </li>
                    <li class="flex justify-between items-center text-sm border-t border-slate-200 pt-6">
                        <span class="text-slate-400 font-bold uppercase">Enrolled</span>
                        <span class="text-dark font-black">2.5k Students</span>
                    </li>
                    <li class="flex justify-between items-center text-sm border-t border-slate-200 pt-6">
                        <span class="text-slate-400 font-bold uppercase">Language</span>
                        <span class="text-dark font-black">English</span>
                    </li>
                </ul>
                <a href="#" class="block w-full text-center bg-primary text-white py-5 rounded-2xl font-bold mt-10 hover:bg-orange-600 transition-all shadow-xl shadow-orange-100">
                    Buy This Course
                </a>
            </div>

            <!-- Ad/Promo Mockup -->
            <div class="bg-dark text-white p-10 rounded-[2.5rem] relative overflow-hidden group">
                <div class="relative z-10">
                    <h3 class="text-2xl font-black mb-4">Want to get <span class="text-primary">20% off</span> for early bird?</h3>
                    <p class="text-slate-400 text-sm mb-8 leading-relaxed">Limitless learning, more possibilities for your future career growth.</p>
                    <a href="contact.php" class="inline-block bg-white text-dark px-8 py-3 rounded-full font-bold hover:bg-primary hover:text-white transition-all">Get Offer</a>
                </div>
                <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-primary/20 rounded-full group-hover:scale-120 transition-transform"></div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
