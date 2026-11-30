</main>
        </div>
    </div>

    <script src="http://localhost/bpbd/public//js/admin.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const mainContent = document.querySelector('main.overflow-y-auto');
        if (!mainContent) return;

        // Cek apakah kita berada di halaman profil dengan mencari section
        const sections = document.querySelectorAll('#tentang-kami, #struktur-organisasi, #profil-pimpinan');
        if (sections.length === 0) return;

        const navLinks = document.querySelectorAll('#profil-dropdown a');

        const onScroll = () => {
            let currentSectionId = '';

            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                // Memberi offset 120px agar section terdeteksi lebih awal
                if (mainContent.scrollTop >= sectionTop - 120) {
                    currentSectionId = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('bg-orange-700', 'font-semibold');
                // Href di link adalah '...#section-id'
                if (link.href.includes('#' + currentSectionId)) {
                    link.classList.add('bg-orange-700', 'font-semibold');
                }
            });
        };

        // Panggil sekali saat load untuk menandai section pertama
        onScroll();
        // Panggil setiap kali ada scroll di main content
        mainContent.addEventListener('scroll', onScroll);
    });
    </script>
</body>
</html>
