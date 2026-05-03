<?php include 'includes/header.php'; ?>

<section class="relative h-[80vh] flex items-center justify-center">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?q=80&w=2070" class="w-full h-full object-cover brightness-50" alt="Hero Image">
    </div>
    
    <div class="relative z-10 text-center text-white px-4">
        <h1 class="text-5xl md:text-7xl font-bold mb-4">Cita Rasa Asli Nusantara</h1>
        <p class="text-xl md:text-2xl mb-8 max-w-2xl mx-auto text-stone-200">Menghidangkan kelezatan rempah tradisional dengan sentuhan modern yang menggugah selera.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="menu.php" class="bg-red-700 hover:bg-red-800 text-white px-8 py-4 rounded-full text-lg font-bold transition shadow-lg">Lihat Menu</a>
            <a href="contact.php" class="bg-white hover:bg-stone-100 text-red-700 px-8 py-4 rounded-full text-lg font-bold transition shadow-lg">Reservasi</a>
        </div>
    </div>
</section>

<section class="py-20 max-w-6xl mx-auto px-4 text-center">
    <h2 class="text-3xl font-bold mb-12">Kenapa Memilih Kami?</h2>
    <div class="grid md:grid-cols-3 gap-8">
        <div class="p-6 bg-white rounded-2xl shadow-sm border border-stone-100">
            <div class="text-red-700 text-4xl mb-4 text-center">🥘</div>
            <h3 class="text-xl font-bold mb-2">Bahan Segar</h3>
            <p class="text-stone-600">Hanya menggunakan bahan baku pilihan dari petani lokal Indonesia.</p>
        </div>
        <div class="p-6 bg-white rounded-2xl shadow-sm border border-stone-100">
            <div class="text-red-700 text-4xl mb-4 text-center">👨‍🍳</div>
            <h3 class="text-xl font-bold mb-2">Chef Ahli</h3>
            <p class="text-stone-600">Dimasak oleh koki berpengalaman di bidang masakan nusantara.</p>
        </div>
        <div class="p-6 bg-white rounded-2xl shadow-sm border border-stone-100">
            <div class="text-red-700 text-4xl mb-4 text-center">✨</div>
            <h3 class="text-xl font-bold mb-2">Higienis</h3>
            <p class="text-stone-600">Standar kebersihan dapur yang ketat demi kenyamanan Anda.</p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>