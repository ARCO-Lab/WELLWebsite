<?php
// The "Read Our Publication" section of the About page: a single, image-free band that points readers
// to the peer-reviewed paper describing WELL, with a short plain-language blurb, a call-to-action link
// to the article, and the full citation.
//
// This stays developer-owned code (it is rendered from the foot of sections/team.php, see that file for
// why) rather than an editable block, so the citation and the external link stay accurate. To change
// the blurb or add a second paper later, edit this file.
defined( 'ABSPATH' ) || exit; // Only WordPress may load this file; a direct request gets an empty page.

$well_paper_url = 'https://journals.lib.unb.ca/GC/en/article/view/41108';
$well_paper_doi = 'https://doi.org/10.12789/geocanj.2026.53.238';
?>
<section class="content-area cool-grey my-4">
  <div class="container">
    <div class="row">
      <div class="col-md-10 col-lg-8 mx-auto text-center my-3">
        <h2>Read Our Publication</h2>
        <p>The full story behind WELL &mdash; why we built an outdoor environmental lab right on campus, how students and researchers use it across geoscience, engineering and beyond, and what we have learned from teaching with it &mdash; is now published in <em>Geoscience Canada</em>. If you would like the background behind everything on this site, the paper is a good place to start.</p>
        <p class="mt-4">
          <a class="btn btn-primary btn-lg text-center" style="background-color: #fdbf57; color: black; border-color: #FDBF57;" href="<?php echo esc_url( $well_paper_url ); ?>" target="_blank" rel="noopener noreferrer">Read the paper</a>
        </p>
        <p class="small text-muted mt-4 mb-0">
          Papangelakis, E., Szeitz, A. J., Giamou, M., Elankumaran, L., Waddington, J. M., &amp; Carey, S. K. (2026). The Watershed and Ecosystems Living Lab (WELL): A Multidisciplinary On-Campus Outdoor Learning Environment for Geoscience and STEM Education. <em>Geoscience Canada, 53</em>(4), 271&ndash;287. <a href="<?php echo esc_url( $well_paper_doi ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $well_paper_doi ); ?></a>
        </p>
      </div>
    </div>
  </div>
</section>
