<?php $home = getSheet('home'); ?>

<?php foreach ($home->group['hero'] as $item) {?>
<!-- ======= Hero Section ======= -->
  <section id="hero" class="d-flex align-items-center">
    <div class="container" data-aos="zoom-out" data-aos-delay="100">	
      <h1><?php $home->getValue($item, 'title'); ?></h1>
      <h2><?php $home->getValue($item, 'content'); ?></h2>
      <div class="d-flex">
        <a href="<?php $home->getValue($item, 'link'); ?>" target="_blank" class="btn-get-started scrollto"><?php $home->getValue($item, 'linkText'); ?></a>
        <!--<a href="<?php $home->getValue($item, 'link2'); ?>" class="venobox btn-watch-video" data-vbtype="video" data-autoplay="true"><?php $home->getValue($item, 'link2Text'); ?> <i class="icofont-play-alt-2"></i></a>-->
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
