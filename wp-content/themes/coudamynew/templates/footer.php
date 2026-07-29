<?php use Roots\Sage\Extras; ?>
<footer class="content-info" role="contentinfo">
  <nav class="post-nav">
    <a class="post-nav-link prev" data-direction="prev" href="<?= Extras\get_neighbor_permalink('prev'); ?>">
      <?= Extras\get_svg('icons/left'); ?>
    </a>
    <!-- Button trigger modal -->
    <a class="post-nav-link next" data-direction="next" href="<?= Extras\get_neighbor_permalink('next'); ?>">
      <?= Extras\get_svg('icons/right'); ?>
    </a>
  </nav>
  <nav class="main_nav">
    <a href="#" class="menu_trigger">menu</a>
  </nav>
  <div class="container">
    <?php dynamic_sidebar('sidebar-footer'); ?>
  </div>
</footer>
