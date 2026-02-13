<?php 
include 'includes/header.php'; 

// Fetch teacher by ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$teacher = null;
foreach ($teachers as $t) {
    if ($t['id'] == $id % 10 || $t['id'] == $id) {
        $teacher = $t;
        break;
    }
}

if (!$teacher) $teacher = $teachers[0];
?>

<!-- Teacher Detail Header -->
<section class="bg-slate-50 pt-24 pb-0 overflow-hidden border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-end">
            <div class="pb-24" data-aos="fade-right">
                <h5 class="text-primary font-bold tracking-widest uppercase mb-4"><?php echo $teacher['role']; ?></h5>
                <h1 class="text-5xl lg:text-7xl font-black text-dark mb-8 leading-tight"><?php echo $teacher['name']; ?></h1>
                <p class="text-slate-500 text-lg leading-relaxed mb-10 max-w-xl">
                    <?php echo $teacher['bio']; ?> 
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. 
                </p>
                <div class="flex gap-6">
                    <a href="#" class="w-14 h-14 rounded-full bg-white flex items-center justify-center text-xl text-slate-400 hover:text-primary transition-all border border-slate-100 shadow-sm"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="w-14 h-14 rounded-full bg-white flex items-center justify-center text-xl text-slate-400 hover:text-primary transition-all border border-slate-100 shadow-sm"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="w-14 h-14 rounded-full bg-white flex items-center justify-center text-xl text-slate-400 hover:text-primary transition-all border border-slate-100 shadow-sm"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="relative" data-aos="fade-up">
                <img src="<?php echo $teacher['image']; ?>" alt="<?php echo $teacher['name']; ?>" class="relative z-10 w-full lg:w-[500px] ml-auto">
                <div class="absolute -bottom-20 right-0 w-[500px] h-[500px] bg-orange-100 rounded-full -z-0 translate-y-1/2"></div>
            </div>
        </div>
    </div>
</section>

<!-- Teacher Content -->
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-20">
            <div class="lg:col-span-2">
                <h2 class="text-3xl font-black text-dark mb-8">Personal Biography</h2>
                <div class="prose prose-lg text-slate-500 max-w-none space-y-6">
                    <p>
                        Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
                    </p>
                    <p>
                        Curabitur pretium tincidunt lacus. Nulla gravida orci a odio. Nullam varius, turpis et commodo pharetra, est eros bibendum elit, nec luctus magna felis sollicitudin mauris. Integer in mauris eu nibh euismod gravida. 
                    </p>
                </div>
                
                <h3 class="text-2xl font-black text-dark mt-16 mb-8">Professional Skills</h3>
                <div class="space-y-8">
                    <div>
                        <div class="flex justify-between font-bold text-dark mb-3">
                            <span>Teaching Experience</span>
                            <span>95%</span>
                        </div>
                        <div class="h-3 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-primary rounded-full transition-all duration-1000" style="width: 95%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between font-bold text-dark mb-3">
                            <span>Communication</span>
                            <span>85%</span>
                        </div>
                        <div class="h-3 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-blue-500 rounded-full transition-all duration-1000" style="width: 85%"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="space-y-10">
                <div class="bg-slate-50 p-10 rounded-[2.5rem] border border-slate-100">
                    <h3 class="text-2xl font-black text-dark mb-8">Contact Info</h3>
                    <ul class="space-y-6">
                        <li class="flex items-center gap-4 text-slate-500">
                            <i class="fa fa-envelope text-primary"></i>
                            <span><?php echo strtolower(str_replace(' ', '.', $teacher['name'])); ?>@shelly.edu</span>
                        </li>
                        <li class="flex items-center gap-4 text-slate-500">
                            <i class="fa fa-phone text-primary"></i>
                            <span>+1 234 567 890</span>
                        </li>
                    </ul>
                </div>
                
                <div class="bg-primary p-10 rounded-[2.5rem] text-white">
                    <h3 class="text-2xl font-black mb-6">Need Help?</h3>
                    <p class="text-orange-100 mb-8 leading-relaxed">If you have any questions regarding our classes or teachers, please don't hesitate to contact us.</p>
                    <a href="contact.php" class="inline-block bg-dark px-10 py-4 rounded-full font-bold hover:bg-slate-900 transition-all">Get in Touch</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
