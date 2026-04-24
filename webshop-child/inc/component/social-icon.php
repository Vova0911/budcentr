<?php
add_action( 'wp_footer', function() { ?>

    <?php if ( get_field( 'social_show', 'options' ) ) : ?>
        <style>

            .box-chat {
                display: inline-block;
                position: fixed;
                z-index: 100;
                bottom: 3rem;
                left: auto;
                right: 9rem;
                width: 50px;
                height: 50px;
                margin-left: 5px;
                -o-transition: all 0.5s ease;
                -webkit-transition: all 0.5s ease;
                transition: all 0.5s ease;
            }

            .box-chat a {
                -webkit-transition: all .3s ease;
                -o-transition: all .3s ease;
                transition: all .3s ease;
            }

            .box-chat .chat-btn {
                padding: 0;
                border: none;
                background: none;
                width: 5rem;
                height: 5rem;
                z-index: 2;
                position: relative;
                cursor: pointer;
            }

            .box-chat .chat-img {
                opacity: 0;
                width: 50px;
                height: 50px;
            }

            .box-chat > .chat-img {
                position: absolute;
                z-index: 1;
            }


            .box-chat .exit {
                opacity: 0;
                position: absolute;
                top: 0;
                left: 0;
                -webkit-transform: rotate(0deg);
                -ms-transform: rotate(0deg);
                transform: rotate(0deg);
            }

            .box-chat .chat {
                opacity: 1;
                position: relative;
            }

            .box-chat.active > .chat-img {
                opacity: 1;
            }


            .box-chat.active .chat-btn .exit {
                opacity: 1;
            }

            .box-chat.active .chat-btn .chat {
                opacity: 0;
            }
            .box-form-bay .text-thenks {
                transition: all 0.3s;
                opacity: 0;
                visibility: hidden;
                position: absolute;
                z-index: 5;
                top: 0;
                bottom: 0;
                left: 0;
                right: 0;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.6rem;
                font-weight: 500;
                background-color: #f8f8f8;
                padding: 1rem;
            }
            .box-form-bay .text-thenks.active {
                opacity: 1;
                visibility: visible;
            }
            .box-form-bay .text-thenks p {
                font-size: 2.2rem;
            }

            .box-form-bay .text-thenks div {
                display: inline-block;
                text-align: center;
            }

            .box-form-bay {
                background-color: #f8f8f8;
                padding: 2rem;
                position: relative;
            }

            .box-form-bay input, .box-form-bay label, .box-form-bay button {
                width: 100%;
            }
            .box-form-bay h3 {
                text-align: center;
            }

            .box-chat svg:nth-child(2){
                display: none;
            }

            .box-chat.active svg:nth-child(2){
                display: block;
            }

            .box-chat.active svg:first-child{
                display: none;
            }

            .chat-btn svg ellipse, .chat-btn svg g {
                fill: <?php echo get_field( 'social_scolor', 'options' ); ?> !important;
            }

            .pulse::after,
            .pulse::before {
                content: '';
                position: absolute;
                border: 0.2rem solid <?php echo get_field( 'social_scolor', 'options' ); ?>;
                left: -1rem;
                opacity: 0;
                right: -1rem;
                top: -1rem;
                bottom: -1rem;
                border-radius: 50%;
                animation: pulse 2.5s linear infinite;
            }

            .pulse::after {
                animation-delay: 1.25s;
            }

            @keyframes pulse {
                0% {
                    transform: scale(0.5);
                    opacity: 0;
                }
                50% {
                    opacity: 1;
                }
                100% {
                    transform: scale(1.2);
                    opacity: 0;
                }
            }




            <?php $i=0; while( have_rows('social_items', 'options') ) : the_row(); $i++; ?>

            .box-chat.active .icon-<?php echo $i; ?> {
                -webkit-transform: translateY(<?php echo -100 - (($i - 1) * 60) ?>px);
                -ms-transform: translateY(<?php echo -100 - (($i - 1) * 60) ?>px);
                transform: translateY(<?php echo -100 - (($i - 1) * 60) ?>px);
                -webkit-transition-delay: 0.2s, 0s, 0s, 0.<?php echo ($i * 2) ?>s;
                -o-transition-delay: 0.2s, 0s, 0s, 0.<?php echo ($i * 2) ?>s;
                transition-delay: 0.<?php echo ($i * 2) ?>s, 0s, 0s, 0.<?php echo str_replace('.', '', $i * 0.25) ?>s;
                animation-delay: <?php echo ($i * 2) ?>s;
            }

            <?php endwhile; ?>
        </style>
        <?php if ( have_rows( 'social_items', 'options' ) ) : ?>
            <div class="box-chat">
                <?php $i=0; while ( have_rows( 'social_items', 'options' ) ) :
                    the_row(); $i++; ?>

                    <?php if ( $link = get_sub_field( 'link', 'options' ) ) : ?>
                    <a class="chat-img icon-<?php echo $i; ?>" href="<?php echo esc_url( $link ); ?>" target="_blank">
                        <img svg="true" width="50" height="50" class="" src="<?php echo esc_url( get_sub_field( 'icon', 'options' ) ); ?>" alt="">
                    </a>
                <?php endif; ?>

                <?php endwhile; ?>
                <button class="js-chat-btn chat-btn pulse">
                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                         viewBox="-496 507.7 54 54" style="enable-background-color:new -496 507.7 54 54;" xml:space="preserve">
    <style type="text/css">.chaty-sts1{fill: #FFFFFF;}.chaty-st0{fill: #808080;}</style><g><circle cx="-469" cy="534.7" r="27" fill="<?php echo esc_html( get_field( 'social_scolor', 'options' )); ?>>"></circle></g><path class="chaty-sts1" d="M-459.9,523.7h-20.3c-1.9,0-3.4,1.5-3.4,3.4v15.3c0,1.9,1.5,3.4,3.4,3.4h11.4l5.9,4.9c0.2,0.2,0.3,0.2,0.5,0.2 h0.3c0.3-0.2,0.5-0.5,0.5-0.8v-4.2h1.7c1.9,0,3.4-1.5,3.4-3.4v-15.3C-456.5,525.2-458,523.7-459.9,523.7z"></path><path class="chaty-st0" d="M-477.7,530.5h11.9c0.5,0,0.8,0.4,0.8,0.8l0,0c0,0.5-0.4,0.8-0.8,0.8h-11.9c-0.5,0-0.8-0.4-0.8-0.8l0,0C-478.6,530.8-478.2,530.5-477.7,530.5z"></path><path class="chaty-st0" d="M-477.7,533.5h7.9c0.5,0,0.8,0.4,0.8,0.8l0,0c0,0.5-0.4,0.8-0.8,0.8h-7.9c-0.5,0-0.8-0.4-0.8-0.8l0,0C-478.6,533.9-478.2,533.5-477.7,533.5z"></path></svg>
                    <svg viewBox="0 0 52 52" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <ellipse cx="26" cy="26" rx="26" ry="26" fill="<?php echo esc_html( get_field( 'social_scolor', 'options' )); ?>"></ellipse>
                        <rect width="27.1433" height="3.89857" rx="1.94928" transform="translate(18.35 15.6599) scale(0.998038 1.00196) rotate(45)" fill="white"></rect>
                        <rect width="27.1433" height="3.89857" rx="1.94928" transform="translate(37.5056 18.422) scale(0.998038 1.00196) rotate(135)" fill="white"></rect>
                    </svg>
                </button>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <script>
        addEventListener("DOMContentLoaded", (event) => {
        // ==========================================================
            $('.js-chat-btn, .js-chat-open').click(function (e){
                e.preventDefault();
                $('.box-chat').toggleClass('active');
            });
        });
    </script>

<?php });


