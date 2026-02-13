<?php include 'includes/header.php'; ?>

<!-- Breadcrumb Header -->
<section class="bg-slate-50 py-20 border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h1 class="text-4xl lg:text-5xl font-black text-dark mb-4" data-aos="fade-up">Upcoming Events</h1>
        <div class="flex justify-center items-center gap-2 text-slate-400 font-bold" data-aos="fade-up" data-aos-delay="100">
            <a href="index.php" class="hover:text-primary transition-colors">Home</a>
            <i class="fa fa-chevron-right text-[10px]"></i>
            <span class="text-dark">Events</span>
        </div>
    </div>
</section>

<!-- Events List -->
<section class="py-24 bg-white">
    <div class="max-w-4xl mx-auto px-6">
        <?php foreach($events as $event): ?>
            <?php include 'components/event-row.php'; ?>
        <?php endforeach; ?>
        
        <!-- Mocking more events -->
        <?php foreach($events as $event): ?>
            <?php $event['id'] += 10; include 'components/event-row.php'; ?>
        <?php endforeach; ?>
        
        <div class="text-center mt-20" data-aos="fade-up">
            <button class="bg-primary text-white px-10 py-4 rounded-full font-bold hover:bg-orange-600 transition-all shadow-xl shadow-orange-100">
                Load More Events
            </button>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
