<?php 
session_start();

require 'php/auth.php';
require 'php/conn.php';
require_once 'header.php';

?>
    <main class="main-area fix">
      <!-- tg-banner-area -->
      <section class="tg-banner-area banner-bg jarallax parallax-img">
        <div class="container">
          <div class="row align-items-center justify-content-center">
            <div class="col-xl-6 col-lg-6 order-0 order-lg-2">
              <div class="tg-banner-img text-center wow fadeInRight" data-wow-delay=".6s"></div>
            </div>
            <div class="col-xl-12 col-lg-12 col-md-10">
              <div class="tg-banner-content">
                <h4 class="sub-title wow fadeInUp" data-wow-delay=".2s">Hidup sehat dengan</h4>
                <h2 class="title wow fadeInUp" data-wow-delay=".4s">Mengatur rutinitas keseharian</h2>
                <p class="wow fadeInUp" data-wow-delay=".6s">Ayuk!! Hidup sehat dengan cara mengatur rutinitas kesehariant</p>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- banner-area-end -->
      <!-- tanya-area -->
      <section id="ingredient" class="tg-supplement-area pt-130 pb-120">
        <div class="tg-supplement-bg"></div>
        <div class="container">
          <div class="tg-supplement-inner">
            <div class="row justify-content-center">
              <div class="col-lg-6 col-md-8 order-0 order-lg-2">
                <div class="tg-supplement-img text-end wow fadeInRight" data-wow-delay=".2s">
                  <img src="assets/img/others/tanya1.png" alt="" />
                </div>
                <div class="tg-supplement-shape">
                  <img src="assets/img/others/supplement_shape02.png" alt="" class="rotateme" />
                </div>
              </div>
              <div class="col-lg-6">
                <div class="tg-supplement-content mt-60 wow fadeInLeft" data-wow-delay=".2s">
                  <div class="tg-section-title mb-25">
                    <h2 class="title">
                      Apa itu <br />
                      rutinitas keseharian??
                    </h2>
                  </div>
                  <p>
                    Rutinitas keseharian itu serangkaian kegiatan yang dilakukan secara teratur setiap hari untuk menjaga keteraturan dan efisiensi dalam kehidupan sehari-hari seseorang.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- tanya-area-end -->
      <!-- penting-area -->
      <section id="ingredient" class="tg-supplement-area pt-130 pb-120">
        <div class="tg-supplement-bg"></div>
        <div class="container">
          <div class="tg-supplement-inner">
            <div class="row justify-content-center">
              <div class="kanan col-lg-6 col-md-8">
                <div class="tg-supplement-img text-end wow fadeInRight" data-wow-delay=".2s">
                  <img src="assets/img/others/seru.png" alt="" />
                </div>
                <div class="tg-supplement-shape">
                  <img src="assets/img/others/supplement_shape02.png" alt="" class="rotateme" />
                </div>
              </div>
              <div class="col-lg-6 order-0 order-lg-2">
                <div class="tg-supplement-content mt-60 wow fadeInLeft" data-wow-delay=".2s">
                  <div class="tg-section-title mb-25">
                    <h2 class="title">
                      atur rutinitas keseharian <br />
                      tuh penting!!
                    </h2>
                  </div>
                  <p>Soalnya... dengan mengatur rutinitas keseharian, kita dapat menciptakan pola hidup yang lebih teratur, efisien, dan memungkinkan kita untuk meraih potensi penuh kita dalam berbagai aspek kehidupan.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- penting-area-end -->
      <!-- peduli-area -->
      <section id="ingredient" class="tg-supplement-area pt-130 pb-120">
        <div class="tg-supplement-bg"></div>
        <div class="container">
          <div class="tg-supplement-inner">
            <div class="row justify-content-center">
              <div class="col-lg-6 col-md-8 order-0 order-lg-2">
                <div class="tg-supplement-img text-end wow fadeInRight" data-wow-delay=".2s">
                  <img src="assets/img/others/peduli.png" alt="" />
                </div>
                <div class="tg-supplement-shape">
                  <img src="assets/img/others/supplement_shape02.png" alt="" class="rotateme" />
                </div>
              </div>
              <div class="col-lg-6">
                <div class="tg-supplement-content mt-60 wow fadeInLeft" data-wow-delay=".2s">
                  <div class="tg-section-title mb-25">
                    <h2 class="title">
                      Kenapa harus <br />
                      peduli?
                    </h2>
                  </div>
                  <p>Ya...balik lagi, dengan memperhatikan dan peduli dalam mengatur rutinitas keseharian, kita dapat meningkatkan kualitas hidup secara keseluruhan dan mencapai potensi penuh kita dalam berbagai aspek kehidupan.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- peduli-area-end -->
      <!-- mulai-area -->
      <section id="ingredient" class="tg-supplement-area pt-130 pb-120">
        <div class="tg-supplement-bg"></div>
        <div class="container">
          <div class="tg-supplement-inner">
            <div class="row justify-content-center">
              <div class="kanan col-lg-6 col-md-8">
                <div class="tg-supplement-img text-end wow fadeInRight" data-wow-delay=".2s">
                  <img src="assets/img/others/mulai.png" alt="" />
                </div>
                <div class="tg-supplement-shape">
                  <img src="assets/img/others/supplement_shape02.png" alt="" class="rotateme" />
                </div>
              </div>
              <div class="col-lg-6 order-0 order-lg-2">
                <div class="tg-supplement-content mt-60 wow fadeInLeft" data-wow-delay=".2s">
                  <div class="tg-section-title mb-25">
                    <h2 class="title">
                      harus mulai <br />
                      dari mana?
                    </h2>
                  </div>
                  <p>
                    Mengatur rutinitas keseharian memang membutuhkan waktu, kesabaran, dan ketekunan. Mulailah dengan langkah-langkah kecil dan teruslah beradaptasi sesuai kebutuhan Anda.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- penting-area-end -->
      <!-- gimana-area -->
      <section id="ingredient" class="tg-supplement-area pt-130 pb-120">
        <div class="tg-supplement-bg"></div>
        <div class="container">
          <div class="tg-supplement-inner">
            <div class="row justify-content-center">
              <div class="col-lg-6 col-md-8 order-0 order-lg-2">
                <div class="tg-supplement-img text-end wow fadeInRight" data-wow-delay=".2s">
                  <img src="assets/img/others/gimana.png" alt="" />
                </div>
                <div class="tg-supplement-shape">
                  <img src="assets/img/others/supplement_shape02.png" alt="" class="rotateme" />
                </div>
              </div>
              <div class="col-lg-6">
                <div class="tg-supplement-content mt-60 wow fadeInLeft" data-wow-delay=".2s">
                  <div class="tg-section-title mb-25">
                    <h2 class="title">
                      gimana <br />
                      caranya?
                    </h2>
                  </div>
                  <p>
                    
                    Mengatur rutinitas keseharian dengan baik melibatkan beberapa langkah yang bisa Anda ikuti: 
                  </p>
                </div>
              </div>
            </div>
            <div class="row justify-content-center">
              
              <div class="col-lg-12">
                  <div class="tg-supplement-content mt-30 wow fadeInLeft" data-wow-delay=".2s">
                    <p>
                      1. Identifikasi Prioritas: Tentukan apa yang paling penting bagi Anda dalam hidup Anda. Apakah itu pekerjaan, keluarga, kesehatan, atau pengembangan pribadi? Prioritaskan kegiatan-kegiatan yang mendukung tujuan dan nilai-nilai Anda. <br>
                      <br>2. Buat Jadwal Rutin: Buatlah jadwal harian yang mencakup waktu untuk kegiatan-kegiatan penting seperti bangun tidur, sarapan, bekerja, beristirahat, berolahraga, dan waktu luang. Pastikan jadwal Anda realistis dan sesuai dengan kebutuhan dan preferensi Anda.
                      <br><br>3. Tetap Fleksibel: Meskipun penting untuk memiliki rutinitas, tetaplah fleksibel untuk mengakomodasi perubahan dan situasi yang tidak terduga. Jadilah terbuka terhadap penyesuaian jadwal Anda sesuai dengan kebutuhan dan prioritas yang berubah.
                      <br><br>4. Pertimbangkan Waktu Terbaik: Kenali kapan Anda paling produktif dan energik. Manfaatkan waktu-waktu ini untuk menyelesaikan tugas-tugas yang membutuhkan konsentrasi dan fokus tinggi.
                      <br><br>5. Tetapkan Batas Waktu: Tetapkan batas waktu untuk setiap kegiatan agar Anda tidak terjebak dalam satu aktivitas terlalu lama. Hal ini membantu menjaga keseimbangan dan mencegah kelelahan.
                      <br><br>6. Manfaatkan Teknologi: Gunakan aplikasi atau alat digital untuk membantu Anda mengatur rutinitas keseharian, seperti aplikasi pengingat atau kalender elektronik. Teknologi ini dapat membantu Anda mengatur dan mengelola waktu dengan lebih efisien.
                      <br><br>7. Jaga Keseimbangan: Pastikan rutinitas Anda seimbang antara pekerjaan, waktu bersama keluarga, waktu untuk diri sendiri, dan kegiatan-kegiatan lain yang Anda nikmati. Jaga agar Anda tidak terlalu terfokus pada satu aspek hidup saja.
                      <br><br>8. Evaluasi dan Koreksi: Secara berkala, evaluasi efektivitas rutinitas Anda. Identifikasi apa yang berjalan dengan baik dan apa yang perlu diperbaiki. Lakukan perubahan sesuai dengan kebutuhan dan pelajaran yang Anda dapatkan dari pengalaman sebelumnya.
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- gimana-area-end -->
      <!-- manfaat-area -->
      <section id="ingredient" class="tg-supplement-area pt-130 pb-120">
        <div class="tg-supplement-bg"></div>
        <div class="container">
          <div class="tg-supplement-inner">
            <div class="row justify-content-center">
              <div class="kanan col-lg-6 col-md-8">
                <div class="tg-supplement-img text-end wow fadeInRight" data-wow-delay=".2s">
                  <img src="assets/img/others/manfaat.png" alt="" />
                </div>
                <div class="tg-supplement-shape">
                  <img src="assets/img/others/supplement_shape02.png" alt="" class="rotateme" />
                </div>
              </div>
              <div class="col-lg-6 order-0 order-lg-2">
                <div class="tg-supplement-content mt-60 wow fadeInLeft" data-wow-delay=".2s">
                  <div class="tg-section-title mb-25">
                    <h2 class="title">
                      emang apa <br />
                      manfaatnya?
                    </h2>
                  </div>
                  <p>
                    Manfaat dari mengatur rutinitas keseharian termasuk meningkatkan produktivitas, mengurangi stres, 
                    dan menjaga keseimbangan hidup secara keseluruhan.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- manfaat-area-end -->
      <!-- gimana-area -->
      <section id="ingredient" class="tg-supplement-area pt-130 pb-120">
        <div class="tg-supplement-bg"></div>
        <div class="container">
          <div class="tg-supplement-inner">
            <div class="row justify-content-center">
              <div class="col-lg-6 col-md-8 order-0 order-lg-2">
                <div class="tg-supplement-img text-end wow fadeInRight" data-wow-delay=".2s">
                  <img src="assets/img/others/tunggu1.png" alt="" />
                </div>
                <div class="tg-supplement-shape">
                  <img src="assets/img/others/supplement_shape02.png" alt="" class="rotateme" />
                </div>
              </div>
              <div class="col-lg-6">
                <div class="tg-supplement-content mt-60 wow fadeInLeft" data-wow-delay=".2s">
                  <div class="tg-section-title mb-25">
                    <h2 class="title">
                      nunggu <br />
                      apa lagi?
                    </h2>
                  </div>
                  <p>Udah tau kan semua rutinitas keseharian??, jadi nunggu apa lagi yok rubah gaya hidup mu dengan mengatur rutinitas keseharian!! </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>
    <!-- main-area-end -->

    <?php 
   require_once 'footer.php';
   ?>
