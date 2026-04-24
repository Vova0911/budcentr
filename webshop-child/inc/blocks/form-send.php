<?php

?>
<?php
/**
 * Файл шаблону форми замовлення
 */

// 1. ВИНОСИМО ТЕКСТИ СЮДИ.
// Loco Translate сканує цей файл і бачить ці функції, бо вони зовні тегу <script>
$text_sending = __( 'Відправка...', 'miprom' );
$text_error   = __( 'error...', 'miprom' );
?>

<div class="widget widget_nav_menu box-form-bay">
    <div class="text-thenks">
        <?php if ( $thanks_text = get_field( 'thanks_text' ) ) : ?>
            <div><?php echo $thanks_text; ?></div>
        <?php endif; ?>

    </div>
    <?php if ( $title = get_field( 'title' ) ) : ?>
        <h3><?php echo esc_html( $title ); ?>
<!--            :<br><strong>  --><?php //the_title(); ?><!--</strong>-->
        </h3>
    <?php endif; ?>

    <form class="form-bay" id="form-bay">
        <input type="hidden" name="action" value="formbay">
        <input type="hidden" name="title" value="<?php the_title(); ?>">
        <input type="hidden" name="url" value="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>">
        <label for="fio-form">
                    <span class="woocommerce-input-wrapper">
                        <input required id="fio-form" name="name" type="text" placeholder="<?php echo esc_html(get_field( 'name') ? get_field( 'name') : '') ?>">
                    </span>
        </label>

        <label for="phone-form">
                    <span class="woocommerce-input-wrapper">
                        <input required id="phone-form" name="phone" type="text" placeholder="<?php echo esc_html(get_field( 'phone') ? get_field( 'phone') : '') ?>">
                    </span>
        </label>

        <?php if ( $button = get_field( 'button' ) ) : ?>
            <label for="">
                <button class="js-btn-formbay button alt">
                    <?php echo esc_html( $button ); ?>
                </button>
            </label>
        <?php endif; ?>

    </form>

</div>

<script>
    addEventListener("DOMContentLoaded", (event) => {

        $('.form-bay').submit(function (e){
            e.preventDefault();
            var _this = $(this);
            var form_date = _this.serialize();
            //console.log('form_date', form_date);
            $.ajax({
                url: '<?php echo admin_url('admin-ajax.php'); ?>',
                type: 'GET',
                dataType: "json",
                // data: {
                //     action : sendForm,
                //     title : title,
                //     id : id
                // },
                data: form_date,
                beforeSend: function( xhr ) {
                    _this.find('button').text(<?php echo wp_json_encode($text_sending); ?>);
                },
                success: function( data ) {
                    //console.log(data);
                    $('.text-thenks').addClass('active');
                    //
                    //
                    setTimeout(function() {
                        //_this.find('button').text($bt2);
                    }, 0);

                    setTimeout(function() {
                        $('.text-thenks').removeClass('active');
                        //_this.find('button').text($bt0);
                    }, 6000);

                },
                error: function (xhr, ajaxOptions, thrownError) {
                    // $('.pop-form button').text('УПС! Спробуй пізніше..');
                    // setTimeout(function () {
                    _this.find('button').text('<?php echo esc_js( __( 'error...', 'miprom' ) ); ?>');
                    //   $('.pop-form').removeClass('open');
                    //   $('body').removeClass('open-pop');
                    // }, 2000);
                    console.log('error' , xhr.status , thrownError);
                }
            });
        });

    });
</script>