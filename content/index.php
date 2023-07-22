<?php $home = get_sheet('home'); ?>

<?php foreach ($home->sections['hero'] as $item) {?>
<!-- ======= Hero Section ======= -->
  <section id="hero" class="d-flex align-items-center<?php echo uses('custom-image-background') ? ' custom-image-background' : ''; ?>">
    <div class="container" data-aos="zoom-out" data-aos-delay="100">
      <h1><?php item_r('title', $item); ?></h1>
      <h2><?php item_r('content', $item); ?></h2>
      <div class="d-flex">
        <a href="<?php item_r('link', $item); ?>" target="_blank" class="btn-get-started scrollto"><?php item_r('linkText', $item); ?></a>
        <!--<a href="<?php item_r('link2', $item); ?>" class="venobox btn-watch-video" data-vbtype="video" data-autoplay="true"><?php item_r('link2Text', $item); ?> <i class="icofont-play-alt-2"></i></a>-->
      </div>
    </div>
  </section><!-- End Hero --><?php } ?>

<hr />

<div id="slideshow" class="center">
    <div><img src="assets/slides/home5.jpg" alt="home 5" class="img-fluid" /></div>
    <div><img src="assets/slides/home7.jpg" alt="home 7" class="img-fluid" /></div>
    <div><img src="assets/slides/home8.jpg" alt="home 8" class="img-fluid" /></div>
    <div><img src="assets/slides/home1.jpg" alt="home 1" class="img-fluid" /></div>
    <div><img src="assets/slides/home2.jpg" alt="home 2" class="img-fluid" /></div>
    <div><img src="assets/slides/home3.jpg" alt="home 3" class="img-fluid" /></div>
    <div><img src="assets/slides/home4.jpg" alt="home 4" class="img-fluid" /></div>
</div>
     <div style="clear: both"></div>
     <p>In business for over a decade, the name Interlink is synonymous with quality, efficiency and speedy delivery. Call us at +91 044 424 6460 or email us at <a href="mailto:bala@iscindia.net" target="_blank">bala@iscindia.net</a>.</p>
