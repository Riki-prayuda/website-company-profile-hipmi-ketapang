<x-frontend>
    <!--=== page-title-section start ===-->
    <section class="title-hero-bg portfolio-cover-bg"
        style="background:url('{{ url('public/frontend/assets/images/background/background-3.jpg') }}')center center / cover no-repeat;"
        data-stellar-background-ratio="0.2">
        <div class="container">
            <div class="page-title text-center">
                <h1>TENTANG</h1>
                <h4 class="text-uppercase mt-30 white-color">HIPMI KETAPANG</h4>
            </div>
        </div>
    </section>
    <!--=== page-title-section end ===-->

    <!--===  Tentang HIPMI ===-->
    <section class="hipmi-about-video-section">
        <div class="hipmi-about-video-container">

            <!-- tentang -->
            <div class="hipmi-about-video-text">
                <h2 class="hipmi-about-video-title">HIPMI Ketapang</h2>
                <p>
                    Himpunan Pengusaha Muda Indonesia (HIPMI) Badan Pengurus Cabang (BPC) Ketapang merupakan organisasi
                    himpunan yang menaungi
                    para pengusaha muda di Kabupaten Ketapang dari berbagai sektor usaha. Sebagai bagian dari HIPMI di
                    tingkat daerah, HIPMI Ketapang berkomitmen menjadi wadah pembinaan, pengembangan, dan kolaborasi
                    bagi generasi muda yang berwirausaha maupun yang sedang merintis usaha.
                </p>
                <p>
                    Dengan potensi ekonomi Ketapang yang meliputi sektor pertanian, perkebunan, pertambangan, perikanan,
                    UMKM, serta industri kreatif, HIPMI Ketapang hadir untuk mendorong lahirnya pengusaha-pengusaha muda
                    yang inovatif, kompetitif, dan berdaya saing tinggi. Melalui program pelatihan, diskusi bisnis,
                    mentoring, serta networking dengan pelaku usaha dan pemerintah daerah, HIPMI Ketapang berupaya
                    menciptakan ekosistem kewirausahaan yang sehat dan produktif.
                </p>
                <p>
                    HIPMI Ketapang juga aktif menjalin kemitraan strategis dengan berbagai instansi, swasta, dan
                    komunitas lokal dalam rangka membuka peluang usaha, memperkuat kapasitas anggota, serta mendorong
                    kontribusi nyata terhadap perkembangan ekonomi daerah. Dengan semangat kolaborasi, HIPMI Ketapang
                    siap menjadi motor penggerak bagi pertumbuhan ekonomi dan lahirnya generasi pengusaha muda yang
                    tangguh di Kabupaten Ketapang.
                </p>
            </div>

            <!--Video YouTube -->
            <div class="hipmi-about-video-frame">
                <iframe width="560" height="315"
                    src="https://www.youtube.com/embed/-hvpCY6PeQw?si=q4Y1XzZFjPtC1UYn" title="YouTube video player"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            </div>

        </div>
    </section>

    <!--=== Section Visi & Misi HIPMI ===-->
    <section class="hipmi-vision-section">
        <div class="hipmi-vision-container">

            <h2 class="hipmi-vision-title">Visi & Misi HIPMI Ketapang</h2>

            <div class="hipmi-vision-wrapper">

                <!-- Visi Card -->
                <div class="hipmi-vision-card">


                    <div class="hipmi-vision-line"></div>
                    <h3>VISI</h3>
                    <ul>
                        @foreach ($visi as $item)
                            <li>
                                {{ $item->isi }}
                            </li>
                        @endforeach
                    </ul>
                </div>
                <!-- Misi Card -->

                <div class="hipmi-vision-card">
                    <div class="hipmi-vision-line"></div>
                    <h3>MISI</h3>
                    <ul>
                        @foreach ($misi as $item)
                            <li>{{ $item->isi }}</li>
                        @endforeach
                    </ul>
                </div>
                <!-- tujuan card -->
                <div class="hipmi-vision-card">
                    <div class="hipmi-vision-line"></div>
                    <h3>TUJUAN</h3>
                    <ul>
                        @foreach ($tujuan as $item)
                            <li>{{ $item->isi }}</li>
                        @endforeach
                    </ul>
                </div>

            </div>
        </div>
    </section>

    <section class="hipmi-umkm-section">
        <div class="hipmi-umkm-container">

            <h2 class="hipmi-umkm-title">Peran HIPMI dalam Mendorong Digitalisasi UMKM</h2>

            <p class="hipmi-umkm-intro">
                Dengan semakin berkembangnya teknologi informasi dan komunikasi, digitalisasi menjadi suatu keharusan
                bagi UMKM untuk tetap bersaing. HIPMI berperan vital dalam memfasilitasi proses digitalisasi ini dengan
                berbagai inisiatif dan program yang dirancang khusus untuk UMKM.
            </p>

            <div class="hipmi-umkm-grid">

                <div class="hipmi-umkm-item">
                    <h3>Pelatihan dan Edukasi</h3>
                    <p>Salah satu cara yang dilakukan HIPMI untuk membantu UMKM adalah melalui pelatihan dan edukasi.
                        HIPMI sering mengadakan seminar dan workshop yang membahas berbagai aspek digitalisasi, seperti
                        pemasaran digital, penggunaan media sosial untuk bisnis, hingga cara membangun website.</p>
                </div>

                <div class="hipmi-umkm-item">
                    <h3>Penyediaan Platform Digital</h3>
                    <p>HIPMI juga berperan dalam menyediakan platform digital bagi UMKM. Beberapa inisiatif HIPMI
                        melibatkan kerjasama dengan platform e-commerce, di mana UMKM dapat mendaftar dan menjual produk
                        mereka secara online dengan biaya yang terjangkau.</p>
                </div>

                <div class="hipmi-umkm-item">
                    <h3>Akses ke Pembiayaan</h3>
                    <p>Digitalisasi sering memerlukan investasi awal yang tidak sedikit. HIPMI membantu UMKM dengan
                        memberikan akses ke berbagai sumber pembiayaan. Melalui kemitraan dengan lembaga keuangan, HIPMI
                        memberikan informasi dan bantuan pendanaan untuk UMKM yang ingin melakukan digitalisasi.</p>
                </div>

                <div class="hipmi-umkm-item">
                    <h3>Mendorong Kerja Sama dan Kolaborasi</h3>
                    <p>HIPMI juga mendorong kerjasama antar UMKM yang berbeda. Melalui kolaborasi, UMKM dapat saling
                        mendukung dan berbagi pengalaman. Misalnya, UMKM di sektor kuliner dapat bekerjasama dengan UMKM
                        yang bergerak di bidang teknologi untuk menciptakan solusi digital yang tepat guna bagi kedua
                        belah pihak.</p>
                </div>
                <div class="hipmi-umkm-item">
                    <h3>Dukungan dalam Pengembangan Produk</h3>
                    <p>HIPMI juga terlibat dalam membantu UMKM untuk mengembangkan produk yang lebih inovatif dan sesuai
                        dengan kebutuhan pasar. Hal ini termasuk bimbingan dalam desain produk, pengemasan, hingga
                        strategi penetapan harga yang kompetitif.</p>
                </div>

                <div class="hipmi-umkm-item">
                    <h3>Membangun Citra Merek</h3>
                    <p>Citra merek yang baik sangat penting bagi keberhasilan bisnis. HIPMI membantu UMKM dalam
                        membangun citra merek yang kuat melalui pengembangan logo, materi promosi, dan strategi
                        pemasaran yang holistik.</p>
                </div>

                <div class="hipmi-umkm-item">
                    <h3>Konsultasi dan Pendampingan Bisnis</h3>
                    <p>HIPMI juga menawarkan konsultasi dan pendampingan bisnis bagi UMKM yang mengalami kesulitan. Ini
                        termasuk memberikan saran tentang manajemen keuangan, strategi pemasaran, hingga pengembangan
                        produk.</p>
                </div>

                <div class="hipmi-umkm-item">
                    <h3>Penguatan Jaringan</h3>
                    <p>Dengan bergabung dalam HIPMI, para pengusaha dapat membangun jaringan yang lebih luas. Networking
                        menjadi peluang emas untuk menjalin kerjasama bisnis, bertukar ide, dan mencari peluang
                        investasi.</p>
                </div>

                <div class="hipmi-umkm-item">
                    <h3> Penyuluhan tentang Kepatuhan dan Regulasi</h3>
                    <p>Dalam era digital, UMKM juga harus memahami regulasi yang berlaku, baik dalam hal pajak,
                        perlindungan konsumen, dan aturan perdagangan. HIPMI secara aktif memberikan penyuluhan dan
                        informasi mengenai kepatuhan hukum untuk UMKM yang beroperasi di platform digital.</p>
                </div>

            </div>

        </div>
    </section>

    <section class="hipmi-song-section">
        <div class="hipmi-song-container">
            <h2 class="hipmi-umkm-title">MARS DAN HYMNE HIPMI</h2>
            <!-- === MARS HIPMI === -->
            <div class="hipmi-song-item">
                <div class="hipmi-song-video">
                    <iframe width="560" height="315"
                        src="https://www.youtube.com/embed/tXkvCTEy6Ak?si=Ir1a_KHxW1ZC4OXE" title="YouTube video player"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>

                <div class="hipmi-song-text">
                    <h2>Mars HIPMI</h2>
                    <p>
                        Mars HIPMI menggambarkan semangat juang pengusaha muda Indonesia untuk terus berkarya,
                        membangun ekonomi kreatif, dan menjadi bagian dari perubahan bangsa.
                        Lagu ini menjadi simbol motivasi bagi anggota HIPMI untuk tetap produktif, inovatif,
                        dan berkontribusi nyata bagi perekonomian nasional.
                    </p>
                </div>
            </div>

            <!-- === HYMNE HIPMI === -->
            <div class="hipmi-song-item reverse">
                <div class="hipmi-song-video">
                    <iframe width="560" height="315"
                        src="https://www.youtube.com/embed/JC0cIP4z5Dg?si=fqlCWfodYuLU27Qt" title="YouTube video player"
                        frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>

                <div class="hipmi-song-text">
                    <h2>Hymne HIPMI</h2>
                    <p>
                        Hymne HIPMI menggambarkan rasa persatuan, integritas, dan tanggung jawab moral
                        pengusaha muda Indonesia dalam membangun negeri.
                        Lagu ini menjadi pengingat bahwa setiap anggota HIPMI memiliki peran penting
                        dalam memajukan masyarakat melalui dunia usaha.
                    </p>
                </div>
            </div>

        </div>
    </section>

</x-frontend>
