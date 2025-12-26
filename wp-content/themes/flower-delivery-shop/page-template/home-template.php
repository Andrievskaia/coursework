<?php
/**
 * Template Name: Home Template
 */

get_header(); ?>

<main id="skip-content">
  <?php if (get_theme_mod( 'flower_delivery_shop_slider_section_setting','' )) { ?>
    <section id="top-slider">
      <?php if (get_theme_mod( 'flower_delivery_shop_slider_background_image' )) { ?>
          <img class="slider-bg-img" src="<?php echo esc_url( get_theme_mod( 'flower_delivery_shop_slider_background_image' )); ?>">
      <?php } else { ?>
        <div class="main-slider-bg"></div>
      <?php }
       ?>
    <div class="main-slider">
      <div class="container">
        <?php $flower_delivery_shop_slide_pages = array();
          for ( $flower_delivery_shop_count = 1; $flower_delivery_shop_count <= 3; $flower_delivery_shop_count++ ) {
            $flower_delivery_shop_mod = intval( get_theme_mod( 'flower_delivery_shop_top_slider_page' . $flower_delivery_shop_count ));
            if ( 'page-none-selected' != $flower_delivery_shop_mod ) {
              $flower_delivery_shop_slide_pages[] = $flower_delivery_shop_mod;
            }
          }
          if( !empty($flower_delivery_shop_slide_pages) ) :
            $flower_delivery_shop_args = array(
              'post_type' => 'page',
              'post__in' => $flower_delivery_shop_slide_pages,
              'orderby' => 'post__in'
            );
            $flower_delivery_shop_query = new WP_Query( $flower_delivery_shop_args );
            if ( $flower_delivery_shop_query->have_posts() ) :
              $i = 1;
          ?>
          <div class="owl-carousel" role="listbox">
            <?php  while ( $flower_delivery_shop_query->have_posts() ) : $flower_delivery_shop_query->the_post(); ?>
              <div class="slide-box row m-0">
                <div class="col-lg-6 col-md-6 col-sm-12 col-12 align-self-center">
                  <div class="slider-inner-box">
                    <h3 class="m-0"><?php the_title(); ?></h3>
                    <p class="content mt-3"><?php echo esc_html( wp_trim_words( get_the_content(),15 )); ?></p>
                    <div class="slide-btn mt-4">
                      <a href="<?php the_permalink(); ?>"><?php esc_html_e('Shop Now','flower-delivery-shop'); ?></a>
                    </div>
                  </div>
                </div>

                <div class="slider-image col-lg-6 col-md-6 col-sm-12 col-12 align-self-center">
                  <?php if (has_post_thumbnail()) { ?><img class="sider-img" src="<?php the_post_thumbnail_url('full'); ?>" /><?php } else { ?><div class="slide-bg"></div> <?php } ?>
                </div>
              </div>
            <?php $i++; endwhile;
            wp_reset_postdata();?>
          </div>
          <?php else : ?>
            <div class="no-postfound"></div>
          <?php endif;
          endif;?>
        </div>
      </div>
    </section>
  <?php } ?>

<?php if (get_theme_mod( 'flower_delivery_shop_about_us_section_setting','' )) { ?>
  <section id="about-us" class="py-5">
    <div class="container">
      <div class="heading text-center">
        <?php if ( get_theme_mod('flower_delivery_shop_about_us_section_heading') != "" ) {?>
          <h3 class="main_heading m-3"><?php echo esc_html(get_theme_mod('flower_delivery_shop_about_us_section_heading')); ?>
          </h3>
        <?php }?>
        <?php if ( get_theme_mod('flower_delivery_shop_about_us_section_sub_heading') != "" ) {?>
          <h4 class="mb-4"><?php echo esc_html(get_theme_mod('flower_delivery_shop_about_us_section_sub_heading')); ?>
          </h4>
        <?php }?>
      </div>
      <div class="row">
        <div class="col-lg-7 col-md-8 col-sm-12 col-12 align-self-center" id="content-box">
            <div class="tab-content">
              <!--tab 1 -->
              <?php 
                 for($i=1; $i<= 3; $i++ ) {?>
              <div role="tabpanel" class="tab-pane <?php if($i == 1){echo 'active';} ?>" id   ="tab<?php echo esc_attr($i);?>">
                <?php if (get_theme_mod( 'flower_delivery_shop_about_us_left_image'.$i )) { ?>
                  <img src="<?php echo esc_url( get_theme_mod( 'flower_delivery_shop_about_us_left_image'.$i )); ?>">
                <?php } ?>
              </div>
              <?php }?>
            </div>
            <ul class="nav-tabs nav justify-content-center" role="tablist">
              <?php  
                for($i=1; $i<= 3; $i++ ) {?>
                    <?php if ( get_theme_mod('flower_delivery_shop_slideproduct_tab1title'.$i) != "" ) {?>
                        <li class="nav-item mb-5">
                          <a class="nav-link <?php if($i == 1) { echo 'active'; } ?>" href="#tab<?php echo esc_attr($i); ?>" role="tab" data-bs-toggle="tab">
                            <i class="<?php echo esc_attr(get_theme_mod('flower_delivery_shop_slideproduct_tab1title' .$i)); ?>"></i>
                          </a>
                      </li>
                    <?php }?>
              <?php }?>
            </ul>
        </div>
        <div class="col-lg-5 col-md-4 col-sm-12 col-12 content-text align-self-center">
          <?php
            for($i=1; $i<= 3; $i++ ) {?>
            <?php if ( get_theme_mod('flower_delivery_shop_about_us_tab_heading'.$i) != "" || get_theme_mod('flower_delivery_shop_about_us_tab_content'.$i) != ""  ) {?>
              <div class="tab-text mb-5">
                <?php if ( get_theme_mod('flower_delivery_shop_about_us_tab_heading'.$i) != "" ) {?>
                  <h3 class="main_heading m-0"><?php echo esc_html(get_theme_mod('flower_delivery_shop_about_us_tab_heading'.$i)); ?>
                  </h3>
                <?php }?>
                <?php if ( get_theme_mod('flower_delivery_shop_about_us_tab_content'.$i) != "" ) {?>
                  <p class="m-0"><?php echo esc_html(get_theme_mod('flower_delivery_shop_about_us_tab_content'.$i)); ?>
                  </p>
                <?php }?>
              </div>
            <?php }?>
          <?php }?>
        </div>
      </div>
    </div>
  </section>
<?php } ?>
  <section id="page-content">
    <div class="container">
      <div class="py-5">
        <?php
          if ( have_posts() ) :
            while ( have_posts() ) : the_post();
              the_content();
            endwhile;
          endif;
        ?>
      </div>
    </div>
  </section>
</main>

<?php get_footer(); ?>