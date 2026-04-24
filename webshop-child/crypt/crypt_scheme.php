<?php
function crypt_scheme_organization() {
    $schema_organization = [
        '@context' => 'http://schema.org',
        '@type' => 'LocalBusiness',
        'url' => esc_url(home_url() . '/'),
        'priceRange' => '$$',
        'name' => 'MI-PROM - постачальник обладнання для виготовлення пластикових виробів',
        'logo' => 'https://miprom.com.ua/wp-content/uploads/2025/10/logo-svg.svg',
        'image' => [
            'https://miprom.com.ua/wp-content/uploads/2025/10/youtube-scaled-e1759842304785.png',
            'https://miprom.com.ua/wp-content/uploads/2025/11/slaid-6.jpg',
            'https://miprom.com.ua/wp-content/uploads/2025/11/slaid-9.jpg',
        ],
        'sameAs' => [
            'https://www.facebook.com/mipromkhm/',
            'https://www.youtube.com/@mi-prom',
            'https://www.instagram.com/mi.prom.khm/',
            'https://t.me/+IGH7dDeLaMIzYjAy',
        ],
        'currenciesAccepted' => 'UAH',
        'paymentAccepted' => 'cash, credit card',
        'hasMap' => 'https://www.google.com/maps/place/Tov+Mi-Prom/@49.435085,26.9881498,539m/data=!3m2!1e3!4b1!4m6!3m5!1s0x473207b9354d3ca3:0x4b18622c3f918b57!8m2!3d49.435085!4d26.9881498!16s%2Fg%2F11vshd_p03?entry=ttu&g_ep=EgoyMDI2MDIyMy4wIKXMDSoASAFQAw%3D%3D',
        'address' => [
            '@type' => 'PostalAddress',
            '@id' => 'https://miprom.com.ua/contact/',
            'name' => 'MI-PROM Хмельницький',
            'addressRegion' => 'Хмельницька область',
            'addressLocality' => 'Хмельницький',
            'postalCode' => '29000',
            'streetAddress' => 'вул. Зарічанська, 13/б, офіс 424',
            'telephone' => '+380681202000',
            'addressCountry' => 'UA'
        ],
        'contactPoint' => [
            [
                '@type' => 'ContactPoint',
                'telephone' => '+380681202000',
                'contactType' => 'customer support',
            ],
            [
                '@type' => 'ContactPoint',
                'telephone' => '+380961202000',
                'contactType' => 'customer support',
            ],
        ],
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => [
                    'Monday',
                    'Tuesday',
                    'Wednesday',
                    'Thursday',
                    'Friday',
                ],
                'opens' => '09:00',
                'closes' => '18:00',
            ],
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => [
                    'Saturday',
                    'Sunday',
                ],
                'opens' => '00:00',
                'closes' => '00:00',
            ],
        ],
    ];
    echo '<script data-schema="crypt_schema" type="application/ld+json">' . json_encode($schema_organization) . '</script>';
}

function crypt_scheme_home_breadcrumb() {
    $breadcrumbs_data_schema = [];
    $breadcrumbs_data_schema[] = [
        '@type' => 'ListItem',
        'position' => 1,
        'item' => [
            '@id' => esc_url(home_url()),
            'name' => 'Головна',
        ],
    ];
    $position_2_name = get_post_meta(get_option('page_on_front'), '_yoast_wpseo_title', true) ? get_post_meta(get_option('page_on_front'), '_yoast_wpseo_title', true) : 'Головна';
    $position_2_name = '🏭 ' . $position_2_name . ' 🏭';
    $position_2_name = '🏭 Постачальник обладнання для виробництва пластикових виробів 🏭'; //Custom
    $breadcrumbs_data_schema[] = [
        '@type' => 'ListItem',
        'position' => 2,
        'item' => [
            '@id' => esc_url(home_url()). '#header__logo',
            'name' => $position_2_name,
        ],
    ];
    $schema_breadcrumbs = [
        '@context' => 'http://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $breadcrumbs_data_schema,
    ];
    echo '<script data-schema="crypt_schema" type="application/ld+json">' . json_encode($schema_breadcrumbs) . '</script>';
}

function crypt_scheme_page_post_breadcrumb() {
    if(is_front_page()) return;
    $object = get_queried_object();
    $breadcrumbs_data_schema = [];
    $breadcrumbs_data_schema[] = [
        '@type' => 'ListItem',
        'position' => 1,
        'item' => [
            '@id' => esc_url(home_url()),
            'name' => 'Головна',
        ],
    ];
    $position = 2;
    if(isset($object->post_type) && ($object->post_type == 'page' || $object->post_type == 'post')) {
        //parent page
        if($object->post_parent) {
            $parent_post = get_post($object->post_parent);
            $breadcrumbs_data_schema[] = [
                '@type' => 'ListItem',
                'position' => $position++,
                'item' => [
                    '@id' => get_permalink($object->post_parent),
                    'name' => $parent_post->post_title,
                ],
            ];
        }

        //post category
        if ($object->ID && $category = array_shift(get_the_category($object->ID))) {
            $breadcrumbs_data_schema[] = [
                '@type' => 'ListItem',
                'position' => $position++,
                'item' => [
                    '@id' => get_category_link($category->term_id),
                    'name' => $category->name,
                ],
            ];
        }
        //page post
        $breadcrumbs_data_schema[] = [
            '@type' => 'ListItem',
            'position' => $position++,
            'item' => [
                '@id' => get_permalink($object->ID),
                'name' => $object->post_title,
            ],
        ];
    }
    //category single
    if ($object->slug) {
        $breadcrumbs_data_schema[] = [
            '@type' => 'ListItem',
            'position' => $position++,
            'item' => [
                '@id' => get_category_link($object->term_id),
                'name' => $object->name,
            ],
        ];
    }
    $schema_breadcrumbs = [
        '@context' => 'http://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => $breadcrumbs_data_schema,
    ];
    echo '<script data-dev="crypt_schema" type="application/ld+json">' . json_encode($schema_breadcrumbs) . '</script>';
}

function crypt_scheme_video() {
    $file_path = get_template_directory() . '-child/crypt';
    $object = get_queried_object();
    $schema_video_output = false;
    if (isset($object->post_content)) {
        $api_key = "AIzaSyCXTGt87H5fI0G6Dd-wuzQgCynVSA4dftU"; //GOOGLE YouTube API
        $blocks = parse_blocks( $object->post_content );
        $video_hashes = get_youtube_ids_from_blocks( $blocks );
        if (!empty($video_hashes)) {
            foreach ($video_hashes as $video_hash) {
                if (file_exists($file_path . '/video_hash_data/' . $video_hash . '.json')) {
                    $video_data_json = file_get_contents($file_path . '/video_hash_data/' . $video_hash . '.json');
                    $video_data = json_decode($video_data_json, true);
                } else {
                    $url = "https://www.googleapis.com/youtube/v3/videos?id=" . $video_hash . "&key=" . $api_key . "&part=snippet,contentDetails,statistics,status";
                    $video_data_json = file_get_contents($url);
                    $video_data = json_decode($video_data_json, true);
                    file_put_contents($file_path . '/video_hash_data/' . $video_hash . '.json', $video_data_json);
                }

                $schema_video = [
                    '@context' => 'http://schema.org',
                    '@type' => 'VideoObject',
                    'contentUrl' => 'https://www.youtube.com/watch?v=' . $video_hash,
                    'name' => $video_data['items'][0]['snippet']['title'],
                    'description' => $video_data['items'][0]['snippet']['description']?:$video_data['items'][0]['snippet']['title'],
                    'thumbnailUrl' => $video_data['items'][0]['snippet']['thumbnails']['high']['url'],
                    'encodingFormat' => $video_data['items'][0]['contentDetails']['definition'],
                    'uploadDate' => explode('T', $video_data['items'][0]['snippet']['publishedAt'])[0],
                    'duration' => $video_data['items'][0]['contentDetails']['duration'],
                    'interactionCount' => $video_data['items'][0]['statistics']['viewCount'],
                ];
                $schema_video_output .= PHP_EOL . '<script data-dev="crypt_schema" type="application/ld+json">' . json_encode($schema_video) . '</script>' . PHP_EOL;
            }
            echo $schema_video_output;
        }
    }
}

function get_youtube_ids_from_blocks( $blocks ) {
    $video_ids = [];

    // Регулярний вираз для пошуку YouTube ID (11 символів)
    // Працює для: youtube.com/watch?v=..., youtu.be/..., youtube.com/embed/...
    $regex = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i';

    foreach ( $blocks as $block ) {
        // 1. Шукаємо в innerHTML (там зазвичай лежать iframe та сирі посилання)
        if ( ! empty( $block['innerHTML'] ) ) {
            if ( preg_match_all( $regex, $block['innerHTML'], $matches ) ) {
                if ( ! empty( $matches[1] ) ) {
                    $video_ids = array_merge( $video_ids, $matches[1] );
                }
            }
        }

        // 2. Додатково перевіряємо атрибути (блок core/embed часто тримає URL в attrs)
        if ( ! empty( $block['attrs']['url'] ) ) {
            if ( preg_match( $regex, $block['attrs']['url'], $match ) ) {
                $video_ids[] = $match[1];
            }
        }

        // 3. Рекурсивно заходимо у вкладені блоки (колонки, групи тощо)
        if ( ! empty( $block['innerBlocks'] ) ) {
            $inner_ids = get_youtube_ids_from_blocks( $block['innerBlocks'] );
            $video_ids = array_merge( $video_ids, $inner_ids );
        }
    }

    // Видаляємо дублікати, якщо одне й те саме відео зустрілося кілька разів
    return array_unique( $video_ids );
}


function crypt_scheme_image() {
    $object = get_queried_object();
    $schema_images_output = '';
    $img_name = $img_description = $object->post_title;
    $img_author = 'МІ-ПРОМ';
    $img_date = date('Y-m-d', strtotime($object->post_date));
    $img_src = [];
    $template_file_content = $object->post_content;

    preg_match_all('/<img[^>]*src="(.*?)"[^>]*alt=".*?"[^>]*>/', apply_filters( 'the_content', $template_file_content ), $images);

    $images[1] [] = get_the_post_thumbnail_url($object->ID);

    foreach ($images[1] as $image_src) {
        $image_server_src = str_replace(home_url(), $_SERVER['DOCUMENT_ROOT'], $image_src);
        if(!file_exists($image_server_src)) continue;
        $image_server_src_size = getimagesize($image_server_src);
        $img_src[] = ['image_src' => $image_src, 'image_server_src' => $image_server_src, 'width' => $image_server_src_size[0], 'height' => $image_server_src_size[1]];
    }

    foreach ($img_src as $key => $image) {
        $image_position = ++$key;
        $schema_image = [
            '@context' => 'http://schema.org',
            '@type' => 'ImageObject',
            'contentUrl' => $image['image_src'],
            'datePublished' => $img_date,
            'name' => $img_name . ' Image_' . $image_position,
            'description' => $img_name . ' Image_' . $image_position,
            'width' => $image['width'],
            'height' => $image['height'],
            'author' => $img_author,
            'creditText' => $img_author,
            'creator' => [
                '@type' => 'Organization',
                'name' => $img_author,
            ],
        ];
        $schema_images_output .= PHP_EOL . '<script data-dev="crypt_schema" type="application/ld+json">' . json_encode($schema_image) . '</script>' . PHP_EOL;
    }
    echo $schema_images_output;
}

function crypt_scheme_article() {
    $object = get_queried_object();
    if($object->post_type == 'post') {
        //$template_file_content = strip_tags($object->post_content,'<p><ul><ol><li>');
        $template_file_content = strip_tags($object->post_content);
        $logo_link = 'https://miprom.com.ua/wp-content/uploads/2025/10/logo-svg.svg';
        $site_name = get_bloginfo('name');
        $article_link = get_permalink($object->ID);
        $article_image = get_the_post_thumbnail_url($object->ID) ? get_the_post_thumbnail_url($object->ID) : $logo_link;
        $article_name = $object->post_title;
        $article_content = strip_tags($template_file_content);
        $article_content_explode = explode(' ',$article_content);
        foreach ($article_content_explode as $key => $word) {
            if(strlen($word) <= 3) unset($article_content_explode[$key]);
        }
        $article_content_word_count = count($article_content_explode);
        $dt = new DateTime($object->post_date, new DateTimeZone('Europe/Kiev'));
        $article_date = $dt->format('Y-m-d\TH:i:sP');
        $dt_mod = new DateTime($object->post_modified, new DateTimeZone('Europe/Kiev'));
        $article_modified = $dt_mod->format('Y-m-d\TH:i:sP');
        $metadesc = get_post_meta($object->ID, '_yoast_wpseo_metadesc', true);
        if(empty($metadesc)) {
            if (class_exists('WPSEO_Frontend')) {
                global $post;
                $yoast = WPSEO_Frontend::get_instance();
                $metadesc = $yoast->metadesc(false);
            }
        }
        $article_meta_description = !empty($metadesc) ? $metadesc : substr($article_content,0,285) . '...';
        $schema_article = [
            '@context' => 'http://schema.org',
            '@type' => 'Article',
            'headline' => $article_name,
            'image' => $article_image,
            'alternativeHeadline' => $article_name,
            'description' =>  $article_meta_description,
            'datePublished' => $article_date,
            'dateCreated' => $article_date,
            'dateModified' => $article_modified,
            'articleBody' => $template_file_content,
            'wordcount' => $article_content_word_count,
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $article_link
            ],
            "publisher" => [
                '@type' => 'Organization',
                'name' => $site_name,
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => $logo_link
                ],
            ],
            'author' => [
                '@type' => 'Person',
                'name' => 'МІ-ПРОМ'
            ],
        ];
        echo '<script data-schema="crypt_schema" type="application/ld+json">'.json_encode($schema_article).'</script>';
    }
}