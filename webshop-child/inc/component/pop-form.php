<?php


add_action( 'wp_footer', function() { 
 
?>

    <style>

        .popup {
            opacity: 0;
            visibility: hidden;
            transition: all .5s;
        }
        .pop-active  .popup {
            opacity: 1 !important;
            visibility: visible !important;

        }
        .popup .exit {
            background: #fff;
            border-radius: 50%;
            overflow: hidden;
            position: absolute;
            top: -3.5rem;
            right: -3.5rem;
            z-index: 1;
            width: 3rem;
            height: 3rem;
            cursor: pointer;
        }
        .popup .exit:before, .popup .exit:after {
            content: '';
            display: block;
            height: 2px;
            width: 60%;
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            right: 0;
            margin: auto;
            background: #000;
        }
        .popup .exit:before {
            transform: rotate(45deg);
        }
        .popup .exit:after {
            transform: rotate(-45deg);
        }
        .popup h3 {
            text-align: center;
            display: block;
            margin-bottom: 20px;
            font-size: 30px;
            font-weight: 700;
        }
        .popup, .popup .shadow {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .popup .shadow {
            position: absolute;
            background: rgba(0, 0, 0,0.5);
            z-index: 0;
            cursor: pointer;
        }
        .popup .form {
            background: #fff;
            display: inline-block;
            padding: 15px;
            z-index: 1;
            position: relative;
            min-width: 400px;
            max-width: 400px;
        }

        .popup .form label {
            padding-bottom: 10px;
            display: block;
        }
        .popup .form label span {
            display: block;
            font-size: 14px;
            margin-bottom: 5px;
        }
        .popup .form button {
            width: 100%;
        }
        .popup .form label input {
            width: 100%;
            border: 1px solid rgba(0,0,0,.1);
            padding: 12px 0 12px 20px;
        }

        @media (max-width: 500px) {
            .popup .form {
                min-width: 100%;
            }
            .summary.entry-summary .product_title.entry-title {
                font-size: 2.4rem;
                margin-top: 2rem;
                line-height: 1.2;
            }
            .popup .exit {
                top: -4.5rem;
                right: 1.5rem;
            }
        }
        .info-label, .popup  label {
            margin-top: 10px;
            margin-bottom: 10px;
            display: block;
        }

    </style>
    <?php if ( get_field( 'popup_show', 'options' )) : ?>
        <div style="opacity: 0; visibility: hidden" class="popup" >
            <div class="form">
                <span class="exit"></span>
                <form class="js-form-send">
                    <?php if ( $popup_title = get_field( 'popup_title' . lang_slug() , 'options' ) ) : ?>
                        <h3><?php echo esc_html( $popup_title ); ?></h3>
                    <?php endif; ?>

                    <input type="hidden" name="action" value="send">
                    <input type="hidden" name="url" value="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]"; ?>">

                    <div class="row">
                        <?php if ( $popup_input_title = get_field( 'popup_input-title'. lang_slug() , 'options' ) ) : ?>
                            <div class="col-6">
                                <label>
                                    <span><?php echo esc_html( $popup_input_title ); ?></span>
                                    <input type="text" name="name" required>
                                </label>
                            </div>
                        <?php endif;
                        if ( $popup_input_number = get_field( 'popup_input-number'. lang_slug() ,  'options' ) ) : ?>
                            <div class="col-6">
                                <label>
                                    <span class="data-phone"><?php echo esc_html( $popup_input_number ); ?></span>
                                    <input type="text" name="phone" required>
                                </label>
                            </div>
                        <?php endif;
                        if ( $popup_attention = get_field( 'popup_attention'. lang_slug() , 'options' ) ) : ?>
                            <div class="col-12">
                                <strong class="info-label"><?php echo esc_html( $popup_attention ); ?></strong>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php if ( $popup_button = get_field( 'popup_button'. lang_slug() , 'options' ) ) : ?>
                        <button class="button ws-header-button"><?php echo esc_html( $popup_button ); ?></button>
                    <?php endif; ?>


                </form>


                <?php if ( get_field( 'social_show', 'options' ) ) : ?>
                    <div>

                        <?php if ( $popup_question_title = get_field( 'popup_question-title'. lang_slug() , 'options' ) ) : ?>
                            <h3 style="margin-bottom: 1rem; margin-top: 1rem; font-size: 24px;"><?php echo esc_html( $popup_question_title ); ?></h3>
                        <?php endif; ?>
                        <?php if ( $popup_question_text = get_field( 'popup_question-text'. lang_slug() , 'options' ) ) : ?>
                            <div style="text-align: center; font-size: 1.4rem;">
                                <?php echo esc_html( $popup_question_text ); ?>
                            </div>
                        <?php endif; ?>

                        <div style="display: flex; justify-content: center;">
                            <?php if ( have_rows( 'social_items', 'options' ) ) : ?>
                                <?php while ( have_rows( 'social_items', 'options' ) ) :
                                    the_row(); ?>
                                    <?php if ( $link = get_sub_field( 'link', 'options' ) ) : ?>

                                    <div style="margin: 1rem;">
                                        <a class="chat-img viber" href="<?php echo esc_url( $link ); ?>" target="_blank">
                                            <img svg="true" width="50" height="50" class="" src="<?php echo esc_url( get_sub_field( 'icon', 'options' ) ); ?>" alt="">
                                        </a>
                                    </div>
                                <?php endif; ?>

                                <?php endwhile; ?>
                            <?php endif; ?>


                        </div>
                    </div>
                <?php endif; ?>

            </div>
            <div class="shadow"></div>
        </div>
    <?php endif; ?>

    <script>
        jQuery(document).ready(function ($) {


            $('body').on('click', '[href="#js-open-pop"]', function (e) {
                e.preventDefault();
                $('body').toggleClass('pop-active');
                //$('.popup').toggleClass('active');
            });

            $('.popup .shadow, .popup .exit').click(function (e) {
                e.preventDefault();
                $('body').toggleClass('pop-active');
                $('.pop').toggleClass('active');
            });

            $('body').on('click', '.site-sidebar .open', function (){
                var d =  $(this).parent();
                if (d.hasClass('js-open')) {
                    d.removeClass('js-open');
                } else {
                    d.addClass('js-open');
                }
                d.find('.sub-menu').slideToggle();
            })

            $( ".site-sidebar li .sub-menu" ).after('<span class="open"></span>');

            $('.site-sidebar .sub-menu [aria-current="page"]').parents('.current_page_parent').addClass('js-open');
            $('.site-sidebar .sub-menu [aria-current="page"]').parents('.sub-menu').slideToggle();

            $('.site-sidebar ul:not(.sub-menu) [aria-current="page"]').parents('.current_page_item').addClass('js-open');
            $('.site-sidebar ul:not(.sub-menu) [aria-current="page"]').parents('.current_page_item').find('.sub-menu').slideToggle();



            $('.js-form-send').submit(function (e){
                e.preventDefault();
                var _this = $(this);
                var form_date = _this.serialize();



                console.log('form_date', form_date);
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
                        _this.find('button').text('<?php echo esc_js( __( 'Відправка...', 'miprom' ) ); ?>');

                    },
                    success: function( data ) {
                        console.log(data);

                        //$('.pop-form button').text('Done!');
                        // $('.pop-form').removeClass('open');
                        // $('.pop-thenks').addClass('open');
                        //
                        //
                        setTimeout(function() {
                            _this.find('button').text('<?php echo esc_js( __( 'Надіслано', 'miprom' ) ); ?>');
                        }, 0);

                        setTimeout(function() {
                            $('body').removeClass('pop-active');
                            _this.find('button').text('<?php echo esc_js( __( 'Відправити', 'miprom' ) ); ?>');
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
<?php }, 999 );


function send()
{
    $phone = $_GET['phone'];
    $url = $_GET['url'];
    $name = $_GET['name'];

    $phone_format = preg_replace("/[^x\d|*\.]/","",$phone);
//    $token = "6245373174:AAEvyXTe_1QwZhhH8Hd3pQyY5l1SrC38M-A";
    $token = esc_html(get_field( 'token_1', 'options' ));
    $chat_id = esc_html(get_field( 'token_2', 'options' ));
//    $chat_id = "-912387487";
    $arr = array(
        'Джерело -' => 'Замовити дзвінок',
        "Ім'я: " => $name,
        'Телефон: ' => $phone_format,
        "Посилання з якої сторінки був запит: " => $url,
        //'Перейти к деталям заказа: ' => $url_go_order,
        //'tagret man:' => $order_target_man,
    );


    foreach($arr as $key => $value) {
        $txt .= "<b>".$key."</b> ".$value."%0A";
    };


    // $keyboard = json_encode([
    //     "inline_keyboard" => [
    //         [
    //             [
    //                 "text" => "go to order",
    //                 "url" => "https://ramzes-collection.com?order=",
    //             ],
    //         ]
    //     ]
    // ]);
    //$sendToTelegram = fopen("https://api.telegram.org/bot{$token}/sendMessage?chat_id={$chat_id}&parse_mode=html&text={$txt}&reply_markup={$keyboard}","r");
    $sendToTelegram = fopen("https://api.telegram.org/bot{$token}/sendMessage?chat_id={$chat_id}&parse_mode=html&text={$txt}","r");

//    wp_send_json_success($id);
    wp_send_json_success(['success' => true,]); //17.02.2026 Crypt
    //echo $resul;
    wp_die();
}
add_action('wp_ajax_send', 'send');
add_action('wp_ajax_nopriv_send', 'send');