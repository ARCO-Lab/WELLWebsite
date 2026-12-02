<?php
// The template for a page written in wp-admin (Pages), such as Contact: its title and its content.
// The About, Dashboard and News pages have their own templates (page-about.php and so on).
defined( 'ABSPATH' ) || exit; // Only WordPress may load this file; a direct request gets an empty page.

get_header();

while (have_posts()) :
  the_post();
  ?>
<header class="section-intro py-4">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-sm-12">
        <h1 class="mb-4"><?php the_title(); ?></h1>
      </div>
    </div>
  </div>
</header>

<main id="site-content">
  <section class="section-padding">
    <?php
    // A page built in the block editor controls its own width through theme.json's constrained
    // layout (contentSize/wideSize) and useRootPaddingAwareAlignments: normal blocks stay boxed
    // while align:full patterns (e.g. the hero and CTA banners) reach the window edges. A fixed
    // Bootstrap .container would trap those full-width blocks inside it, so block pages use an
    // is-layout-constrained wrapper instead. has-global-padding gives the content its side gutter
    // from theme.json's root spacing.padding, which align:full blocks then break out of. If a page
    // has blocks, it has content, so render it.
    if (has_blocks(get_the_content())) {
      ?>
      <div class="entry-content is-layout-constrained has-global-padding">
        <?php the_content(); ?>
      </div>
      <?php
    } else {
      // Classic (non-block) page: keep the boxed .container so typed prose stays a readable width.
      ?>
      <div class="container">
        <div class="entry-content">
          <?php
          if ('' !== trim(wp_strip_all_tags(get_the_content()))) {
            the_content();
          } else {
            // A published page nobody has written yet. Point to where the team's contacts are.
            echo '<p>This page has no content yet. The WELL team\'s email addresses are on the <a href="' . esc_url(home_url('/about/')) . '">About page</a>.</p>';
          }
          ?>
        </div>
      </div>
      <?php
    }
    ?>
  </section>
</main>
  <?php
endwhile;

get_footer();
