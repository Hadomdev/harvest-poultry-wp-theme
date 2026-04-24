<?php
/**
 * ACF Block: Cooperation
 */
$title        = get_field( 'coop_title' )          ?: 'Співпраця';
$title_tag    = get_field( 'coop_title_tag' )      ?: 'h2';
$intro        = get_field( 'coop_intro' );
$directions   = get_field( 'coop_directions' );
$form_title   = get_field( 'coop_form_title' )      ?: 'Давайте співпрацювати разом';
$form_sub     = get_field( 'coop_form_subtitle' )   ?: 'Заповніть форму і ми зв\'яжемось з вами';
$cf7_shortcode = get_field( 'coop_cf7_shortcode' );
$contacts     = get_field( 'coop_contacts' );
?>
<?php if ( $directions ) : ?>
<script>var coopDirections = <?php echo json_encode( array_column( $directions, 'dir_title' ) ); ?>;</script>
<?php endif; ?>
<section class="about_page">
    <div class="container">
        <div class="cooperation_block">
            <?php harvest_poultry_heading( $title, $title_tag ); ?>
            <?php if ( $intro ) : ?>
            <p><?php echo esc_html( $intro ); ?></p>
            <?php endif; ?>
            <?php if ( $directions ) : ?>
            <div class="cooperation_items">
                <?php foreach ( $directions as $dir ) : ?>
                <div class="cooperation_item">
                    <div class="cooperation_item_title"><?php echo esc_html( $dir['dir_title'] ); ?></div>
                    <p><?php echo esc_html( $dir['dir_text'] ); ?></p>
                    <?php $btn_txt = $dir['dir_btn'] ?: ( function_exists( 'pll__' ) ? pll__( 'Подати заявку' ) : 'Подати заявку' ); ?>
                    <a href="#cooperation-form" class="btn_primery" data-direction="<?php echo esc_attr( $dir['dir_title'] ); ?>"><?php echo esc_html( $btn_txt ); ?></a>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div class="for_container" id="cooperation-form">
                <div>
                    <h3><?php echo esc_html( $form_title ); ?></h3>
                    <p><?php echo esc_html( $form_sub ); ?></p>
                </div>
                <?php if ( $cf7_shortcode ) : ?>
                    <?php echo do_shortcode( $cf7_shortcode ); ?>
                <?php else : ?>
                <p style="color:#595c5f;opacity:.5;font-size:.9rem;">Додайте CF7 шорткод у налаштуваннях блоку</p>
                <?php endif; ?>
            </div>
        </div>

        <?php if ( $contacts ) : ?>
        <div class="about_page_more">
            <?php foreach ( $contacts as $contact ) : ?>
            <div>
                <div class="more_info_title"><?php echo esc_html( $contact['cont_title'] ); ?></div>
                <?php if ( $contact['cont_phones'] ) : ?>
                <ul>
                    <?php foreach ( $contact['cont_phones'] as $phone ) : ?>
                    <li>
                        <a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $phone['phone_num'] ) ); ?>"><?php echo esc_html( $phone['phone_num'] ); ?></a>
                        <p><?php echo esc_html( $phone['phone_name'] ); ?></p>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
