<?php use Roots\Sage\Extras; ?>
<header id="banner" class="banner" role="banner">
  <div class="nav-container">
    <?php //get_template_part('templates/searchform'); ?>
    <nav class="nav-primary" role="navigation">
	<span class="close" onclick="closeModal()"><span class="close-icon"></span></span>
      <?php
      if (has_nav_menu('primary_navigation')) :
        wp_nav_menu([
            'theme_location' => 'primary_navigation',
			'container'      => '',
            'menu_class' => 'nav'
        ]);
      endif;
      ?>
	
      <div class="language__chooser">
		 
    <a href="<?php echo site_url(); ?>/fr/">fr</a> - <a href="<?php echo site_url(); ?>/en/">en</a>
      </div>
    </nav>
  </div>
</header>

<div class="brand header-main-sec <?php if(is_front_page()){ echo "home-page"; } ?>">
	<div class="col-auto brand-opener">
	  <a class="brand-link logo_trigger" href="#" onclick="openModal()">
		<div></div>
		<div></div>
		<div></div>
	  </a>
	</div>
	<a class="brand-link logo_trigger" href="https://coudamyarchitectures.com/category/architectures/">
	  <?= Extras\get_svg('logo-coudamy-svgo'); ?>
	</a>
</div>
<script>
  // Get the modal element
  var modal = document.getElementById("banner");

  // Function to open the modal
  function openModal() {
    modal.style.visibility = "visible";
  }

  // Function to close the modal
  function closeModal() {
    modal.style.visibility = "hidden";
	document.body.classList.remove('menu-open');  
  }

  // Close the modal when clicking outside of it

</script>