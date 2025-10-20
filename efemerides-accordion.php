<?php
/**
 * Plugin Name: Listado de Efemérides
 * Description: Muestra las entradas (con el shortcode: [efemerides_list]) de la categoría Efemérides y las subcategorías (meses) con sus entradas en un acordeón.
 * Version: 1.1
 * Author: Equipo del Portal DGE Gob. de Mendoza
 */

// Crear el shortcode
function efemerides_shortcode() {
    // Obtener la categoría "Efemérides"
    $category_id = get_cat_ID('Efemérides');
    
    if ($category_id) {
        // Obtener las 9 entradas directamente en la categoría "Efemérides"
        $args = array(
            'cat' => $category_id,
            'posts_per_page' => 9
        );
        $posts = new WP_Query($args);

        // Crear el HTML para mostrar las entradas
        $output = '<div class="efemerides-entries">';
        $output .= '<h2>Efemérides</h2>';

        if ($posts->have_posts()) {
            $output .= '<ul>';
            while ($posts->have_posts()) {
                $posts->the_post();
                $output .= '<li><a href="' . get_permalink() . '">' . get_the_title() . '</a></li>';
            }
            $output .= '</ul>';
        } else {
            $output .= '<p>No hay entradas en esta categoría.</p>';
        }

        $output .= '</div>'; // cierra efemerides-entries

        // Mapear las subcategorías a un arreglo con su nombre y el número del mes
        $months_order = array(
            'Enero' => 1,
            'Febrero' => 2,
            'Marzo' => 3,
            'Abril' => 4,
            'Mayo' => 5,
            'Junio' => 6,
            'Julio' => 7,
            'Agosto' => 8,
            'Septiembre' => 9,
            'Octubre' => 10,
            'Noviembre' => 11,
            'Diciembre' => 12
        );

        // Obtener las subcategorías de "Efemérides"
        $args = array(
            'child_of' => $category_id,
            'taxonomy' => 'category',
            'hide_empty' => false
        );
        $subcategories = get_categories($args);

        // Ordenar las subcategorías de acuerdo al número de mes
        usort($subcategories, function($a, $b) use ($months_order) {
            return $months_order[$a->name] - $months_order[$b->name];
        });

        // Mostrar las subcategorías y sus entradas
        foreach ($subcategories as $subcategory) {
            // Obtener las entradas de la subcategoría
            $posts = new WP_Query(array(
                'cat' => $subcategory->term_id,
                'posts_per_page' => -1
            ));

            $output .= '<div class="efemerides-subcategory">';
            $output .= '<button class="accordion-toggle">' . $subcategory->name . '</button>';
            $output .= '<div class="accordion-content" style="display:none;">';

            if ($posts->have_posts()) {
                $output .= '<ul>';
                while ($posts->have_posts()) {
                    $posts->the_post();
                    $output .= '<li><a href="' . get_permalink() . '">' . get_the_title() . '</a></li>';
                }
                $output .= '</ul>';
            } else {
                $output .= '<p>No hay entradas en este mes.</p>';
            }

            $output .= '</div>'; // cierra accordion-content
            $output .= '</div>'; // cierra efemerides-subcategory
        }

        return $output;
    } else {
        return 'No se ha encontrado la categoría Efemérides.';
    }
}
add_shortcode('efemerides_list', 'efemerides_shortcode');

// Agregar el JavaScript para el efecto acordeón
function efemerides_accordion_script() {
    ?>
    <script type="text/javascript">
        document.addEventListener("DOMContentLoaded", function() {
            var acc = document.getElementsByClassName("accordion-toggle");
            for (var i = 0; i < acc.length; i++) {
                acc[i].addEventListener("click", function() {
                    this.classList.toggle("active");
                    var content = this.nextElementSibling;
                    if (content.style.display === "block") {
                        content.style.display = "none";
                    } else {
                        content.style.display = "block";
                    }
                });
            }
        });
    </script>
    <style>
        .efemerides-accordion {
            font-family: Arial, sans-serif;
        }
        .efemerides-subcategory button {
            background-color: #f1f1f1;
            color: #444;
            cursor: pointer;
            padding: 10px;
            width: 100%;
            border: none;
            text-align: left;
            outline: none;
            font-size: 15px;
            transition: 0.4s;
        }
        .efemerides-subcategory button.active, .efemerides-subcategory button:hover {
            background-color: #ddd;
        }
        .efemerides-subcategory .accordion-content {
            padding: 0 18px;
            display: none;
            overflow: hidden;
            background-color: #f9f9f9;
        }
        .efemerides-subcategory ul {
            list-style-type: none;
            padding: 0;
        }
        .efemerides-subcategory li {
            margin: 5px 0;
        }
        .efemerides-subcategory li a {
            text-decoration: none;
            color: #0073aa;
        }
        .efemerides-subcategory li a:hover {
            color: #005177;
        }
    </style>
    <?php
}
add_action('wp_footer', 'efemerides_accordion_script');
