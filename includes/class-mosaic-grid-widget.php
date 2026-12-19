<?php
/**
 * Mosaic Grid Gallery — Widget Elementor
 *
 * @package Mosaic_Grid_Gallery
 */

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Mosaic_Grid_Widget extends Widget_Base {

    /* ------------------------------------------------------------------ */
    /*  Identité widget                                                     */
    /* ------------------------------------------------------------------ */

    public function get_name()       { return 'mosaic-grid-gallery'; }
    public function get_title()      { return 'NK Digital Mosaic Grid Gallery'; }
    public function get_icon()       { return 'eicon-gallery-grid'; }
    public function get_categories() { return [ 'general' ]; }
    public function get_keywords()   { return [ 'bento', 'gallery', 'grid', 'NK', 'photo' ]; }

    public function get_style_depends()  { return [ 'mosaic-grid-gallery' ]; }
    public function get_script_depends() { return [ 'mosaic-grid-gallery' ]; }

    /* ------------------------------------------------------------------ */
    /*  Enregistrement des contrôles                                        */
    /* ------------------------------------------------------------------ */

    protected function register_controls() {

        // ================================================================
        // ONGLET CONTENU
        // ================================================================

        // --- Section : Source (mode images / posts) ---
        $this->start_controls_section( 'section_source', [
            'label' => __( 'Source', 'nk-digital-mosaic-grid-gallery' ),
            'tab'   => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_control( 'source_mode', [
            'label'   => __( 'Mode', 'nk-digital-mosaic-grid-gallery' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'images',
            'options' => apply_filters( 'mosaic_grid_gallery_modes', [
                'images' => __( 'Images (manual)', 'nk-digital-mosaic-grid-gallery' ),
            ] ),
        ] );

        $this->end_controls_section();

        do_action( 'mosaic_grid_gallery_register_controls', $this, 'content' );

        // --- Section : Cellules (Repeater) ---
        $this->start_controls_section( 'section_items', [
            'label'     => __( 'Cells', 'nk-digital-mosaic-grid-gallery' ),
            'tab'       => Controls_Manager::TAB_CONTENT,
            'condition' => [ 'source_mode' => 'images' ],
        ] );

        $repeater = new Repeater();

        $repeater->add_control( 'image', [
            'label'   => __( 'Image', 'nk-digital-mosaic-grid-gallery' ),
            'type'    => Controls_Manager::MEDIA,
            'default' => [ 'url' => Utils::get_placeholder_image_src() ],
        ] );

        $repeater->add_control( 'title', [
            'label'       => __( 'Title', 'nk-digital-mosaic-grid-gallery' ),
            'type'        => Controls_Manager::TEXT,
            'default'     => __( 'My title', 'nk-digital-mosaic-grid-gallery' ),
            'label_block' => true,
        ] );

        $repeater->add_control( 'link', [
            'label'       => __( 'Link (optional)', 'nk-digital-mosaic-grid-gallery' ),
            'type'        => Controls_Manager::URL,
            'placeholder' => 'https://...',
        ] );

        $repeater->add_control( 'orientation', [
            'label'   => __( 'Orientation', 'nk-digital-mosaic-grid-gallery' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'landscape',
            'options' => [
                'portrait'  => __( 'Portrait', 'nk-digital-mosaic-grid-gallery' ),
                'landscape' => __( 'Landscape', 'nk-digital-mosaic-grid-gallery' ),
            ],
        ] );

        $repeater->add_control( 'size', [
            'label'   => __( 'Size', 'nk-digital-mosaic-grid-gallery' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'normal',
            'options' => [
                'small'  => __( 'Small', 'nk-digital-mosaic-grid-gallery' ),
                'normal' => __( 'Normal', 'nk-digital-mosaic-grid-gallery' ),
                'large'  => __( 'Large', 'nk-digital-mosaic-grid-gallery' ),
                'hero'   => __( 'Hero', 'nk-digital-mosaic-grid-gallery' ),
            ],
        ] );

        $repeater->add_control( 'object_position', [
            'label'   => __( 'Image position', 'nk-digital-mosaic-grid-gallery' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'center center',
            'options' => [
                'top left'      => __( '↖ Top left',    'nk-digital-mosaic-grid-gallery' ),
                'top center'    => __( '↑ Top center',    'nk-digital-mosaic-grid-gallery' ),
                'top right'     => __( '↗ Top right',    'nk-digital-mosaic-grid-gallery' ),
                'center left'   => __( '← Center left',  'nk-digital-mosaic-grid-gallery' ),
                'center center' => __( '✛ Center',          'nk-digital-mosaic-grid-gallery' ),
                'center right'  => __( '→ Center right',  'nk-digital-mosaic-grid-gallery' ),
                'bottom left'   => __( '↙ Bottom left',     'nk-digital-mosaic-grid-gallery' ),
                'bottom center' => __( '↓ Bottom center',     'nk-digital-mosaic-grid-gallery' ),
                'bottom right'  => __( '↘ Bottom right',     'nk-digital-mosaic-grid-gallery' ),
            ],
        ] );

        $repeater->add_control( 'zoom_scale', [
            'label'       => __( 'Crop zoom', 'nk-digital-mosaic-grid-gallery' ),
            'type'        => Controls_Manager::SLIDER,
            'default'     => [ 'size' => 1.0 ],
            'range'       => [ 'px' => [ 'min' => 0.8, 'max' => 2.0, 'step' => 0.05 ] ],
            'description' => __( '1.0 = no zoom. Increase to crop tighter, decrease to zoom out.', 'nk-digital-mosaic-grid-gallery' ),
        ] );

        $repeater->add_control( 'height_multiplier', [
            'label'   => __( 'Height multiplier', 'nk-digital-mosaic-grid-gallery' ),
            'type'    => Controls_Manager::SELECT,
            'default' => '1.0',
            'options' => [
                '0.7' => '× 0.7 (very compact)',
                '0.8' => '× 0.8 (compact)',
                '0.9' => '× 0.9 (slightly reduced)',
                '1.0' => '× 1.0 (default)',
                '1.1' => '× 1.1',
                '1.2' => '× 1.2',
                '1.3' => '× 1.3',
                '1.5' => '× 1.5 (extended)',
                '2.0' => '× 2.0 (double height)',
            ],
        ] );

        $repeater->add_control( 'height_multiplier_tablet', [
            'label'       => __( 'Height multiplier — Tablet', 'nk-digital-mosaic-grid-gallery' ),
            'type'        => Controls_Manager::SELECT,
            'default'     => '',
            'options'     => [
                ''    => __( '— Same as desktop —', 'nk-digital-mosaic-grid-gallery' ),
                '0.7' => '× 0.7 (very compact)',
                '0.8' => '× 0.8 (compact)',
                '0.9' => '× 0.9 (slightly reduced)',
                '1.0' => '× 1.0 (default)',
                '1.1' => '× 1.1',
                '1.2' => '× 1.2',
                '1.3' => '× 1.3',
                '1.5' => '× 1.5 (extended)',
                '2.0' => '× 2.0 (double height)',
            ],
            'description' => __( 'Leave empty to inherit the desktop multiplier.', 'nk-digital-mosaic-grid-gallery' ),
        ] );

        $this->add_control( 'items', [
            'label'       => __( 'Cells', 'nk-digital-mosaic-grid-gallery' ),
            'type'        => Controls_Manager::REPEATER,
            'fields'      => $repeater->get_controls(),
            'default'     => $this->get_default_items(),
            'title_field' => '{{{ title }}}',
        ] );

        $this->end_controls_section();

        // --- Section : Grille ---
        $this->start_controls_section( 'section_grid', [
            'label'     => __( 'Grid', 'nk-digital-mosaic-grid-gallery' ),
            'tab'       => Controls_Manager::TAB_CONTENT,
        ] );

        $this->add_responsive_control( 'grid_columns', [
            'label'          => __( 'Columns', 'nk-digital-mosaic-grid-gallery' ),
            'type'           => Controls_Manager::SELECT,
            'default'        => '6',
            'tablet_default' => '3',
            'mobile_default' => '1',
            'options'        => [
                '1' => __( '1 column',  'nk-digital-mosaic-grid-gallery' ),
                '2' => __( '2 columns', 'nk-digital-mosaic-grid-gallery' ),
                '3' => __( '3 columns', 'nk-digital-mosaic-grid-gallery' ),
                '4' => __( '4 columns', 'nk-digital-mosaic-grid-gallery' ),
                '6' => __( '6 columns', 'nk-digital-mosaic-grid-gallery' ),
                '8' => __( '8 columns', 'nk-digital-mosaic-grid-gallery' ),
            ],
        ] );

        $this->add_responsive_control( 'grid_row_height', [
            'label'          => __( 'Base row height (px)', 'nk-digital-mosaic-grid-gallery' ),
            'type'           => Controls_Manager::SLIDER,
            'default'        => [ 'size' => 100 ],
            'tablet_default' => [ 'size' => 90 ],
            'mobile_default' => [ 'size' => 220 ],
            'range'          => [ 'px' => [ 'min' => 60, 'max' => 300, 'step' => 10 ] ],
            'description'    => __( 'Each cell is a multiple of this height, according to the number of rows it spans.', 'nk-digital-mosaic-grid-gallery' ),
        ] );

        $this->add_control( 'grid_gap', [
            'label'     => __( 'Gap between cells (px)', 'nk-digital-mosaic-grid-gallery' ),
            'type'      => Controls_Manager::SLIDER,
            'default'   => [ 'size' => 10 ],
            'range'     => [ 'px' => [ 'min' => 0, 'max' => 40 ] ],
        ] );

        $this->add_control( 'border_radius', [
            'label'   => __( 'Cell corner radius (px)', 'nk-digital-mosaic-grid-gallery' ),
            'type'    => Controls_Manager::SLIDER,
            'default' => [ 'size' => 14 ],
            'range'   => [ 'px' => [ 'min' => 0, 'max' => 48 ] ],
        ] );

        $this->add_control( 'grid_dense', [
            'label'        => __( 'Automatic packing (dense)', 'nk-digital-mosaic-grid-gallery' ),
            'type'         => Controls_Manager::SWITCHER,
            'default'      => 'yes',
            'label_on'     => __( 'Yes', 'nk-digital-mosaic-grid-gallery' ),
            'label_off'    => __( 'No', 'nk-digital-mosaic-grid-gallery' ),
            'return_value' => 'yes',
            'description'  => __( 'The browser fills empty gaps automatically. The visual order may differ from the order of the list.', 'nk-digital-mosaic-grid-gallery' ),
        ] );

        $this->end_controls_section();

        // --- Section : Overlay ---
        $this->start_controls_section( 'section_overlay', [
            'label'     => __( 'Overlay', 'nk-digital-mosaic-grid-gallery' ),
            'tab'       => Controls_Manager::TAB_CONTENT,
            'condition' => [ 'source_mode' => 'images' ],
        ] );

        $this->add_control( 'overlay_style', [
            'label'   => __( 'Overlay style', 'nk-digital-mosaic-grid-gallery' ),
            'type'    => Controls_Manager::SELECT,
            'default' => 'gradient',
            'options' => [
                'solid'    => __( 'Solid color', 'nk-digital-mosaic-grid-gallery' ),
                'gradient' => __( 'Bottom gradient', 'nk-digital-mosaic-grid-gallery' ),
                'full'     => __( 'Full gradient, top to bottom', 'nk-digital-mosaic-grid-gallery' ),
            ],
        ] );

        $this->add_control( 'overlay_color', [
            'label'   => __( 'Color', 'nk-digital-mosaic-grid-gallery' ),
            'type'    => Controls_Manager::COLOR,
            'default' => '#000000',
        ] );

        $this->add_control( 'overlay_opacity', [
            'label'   => __( 'Opacity', 'nk-digital-mosaic-grid-gallery' ),
            'type'    => Controls_Manager::SLIDER,
            'default' => [ 'size' => 0.65 ],
            'range'   => [ 'px' => [ 'min' => 0.1, 'max' => 1, 'step' => 0.05 ] ],
        ] );

        $this->add_control( 'overlay_opacity_mobile', [
            'label'   => __( 'Mobile opacity (title visible)', 'nk-digital-mosaic-grid-gallery' ),
            'type'    => Controls_Manager::SLIDER,
            'default' => [ 'size' => 0.50 ],
            'range'   => [ 'px' => [ 'min' => 0.1, 'max' => 1, 'step' => 0.05 ] ],
        ] );

        $this->end_controls_section();

        // --- Section : Lightbox ---
        $this->start_controls_section( 'section_lightbox', [
            'label'     => __( 'Lightbox', 'nk-digital-mosaic-grid-gallery' ),
            'tab'       => Controls_Manager::TAB_CONTENT,
            'condition' => [ 'source_mode' => 'images' ],
        ] );

        $this->add_control( 'enable_lightbox', [
            'label'        => __( 'Enable lightbox', 'nk-digital-mosaic-grid-gallery' ),
            'type'         => Controls_Manager::SWITCHER,
            'default'      => 'yes',
            'label_on'     => __( 'Yes', 'nk-digital-mosaic-grid-gallery' ),
            'label_off'    => __( 'No', 'nk-digital-mosaic-grid-gallery' ),
            'return_value' => 'yes',
        ] );

        $this->add_control( 'lightbox_note', [
            'type'            => Controls_Manager::RAW_HTML,
            'raw'             => '<em>' . esc_html__( 'Note: the lightbox is automatically disabled for cells that have a link.', 'nk-digital-mosaic-grid-gallery' ) . '</em>',
            'content_classes' => 'elementor-descriptor',
            'condition'       => [ 'enable_lightbox' => 'yes' ],
        ] );

        $this->end_controls_section();

        // ================================================================
        // ONGLET STYLE
        // ================================================================

        // --- Style : Titre (mode images) ---
        $this->start_controls_section( 'style_title', [
            'label'     => __( 'Title', 'nk-digital-mosaic-grid-gallery' ),
            'tab'       => Controls_Manager::TAB_STYLE,
            'condition' => [ 'source_mode' => 'images' ],
        ] );

        $this->add_group_control( Group_Control_Typography::get_type(), [
            'name'     => 'title_typography',
            'selector' => '{{WRAPPER}} .mosaic-grid-title',
        ] );

        $this->add_control( 'title_color', [
            'label'     => __( 'Title color', 'nk-digital-mosaic-grid-gallery' ),
            'type'      => Controls_Manager::COLOR,
            'default'   => '#ffffff',
            'selectors' => [ '{{WRAPPER}} .mosaic-grid-title' => 'color: {{VALUE}};' ],
        ] );

        $this->add_control( 'title_alignment', [
            'label'   => __( 'Alignment', 'nk-digital-mosaic-grid-gallery' ),
            'type'    => Controls_Manager::CHOOSE,
            'options' => [
                'left'   => [ 'title' => 'Gauche',  'icon' => 'eicon-text-align-left' ],
                'center' => [ 'title' => 'Centre',  'icon' => 'eicon-text-align-center' ],
                'right'  => [ 'title' => 'Droite',  'icon' => 'eicon-text-align-right' ],
            ],
            'default'   => 'left',
            'selectors' => [ '{{WRAPPER}} .mosaic-grid-title' => 'text-align: {{VALUE}};' ],
        ] );

        $this->add_control( 'title_padding', [
            'label'      => __( 'Padding', 'nk-digital-mosaic-grid-gallery' ),
            'type'       => Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', 'em' ],
            'default'    => [
                'top' => '12', 'right' => '16',
                'bottom' => '14', 'left' => '16',
                'unit' => 'px', 'isLinked' => false,
            ],
            'selectors' => [
                '{{WRAPPER}} .mosaic-grid-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ] );

        $this->end_controls_section();

        // --- Style : Posts (mode posts) ---
        do_action( 'mosaic_grid_gallery_register_controls', $this, 'style' );


    }

    /* ------------------------------------------------------------------ */
    /*  Helpers                                                             */
    /* ------------------------------------------------------------------ */

    /**
     * Données par défaut pour le repeater (preset bento équilibré)
     */
    protected function get_default_items() {
        $ph = Utils::get_placeholder_image_src();
        return [
            [ 'image' => [ 'url' => $ph ], 'title' => 'Large photo',   'orientation' => 'landscape', 'size' => 'hero'   ],
            [ 'image' => [ 'url' => $ph ], 'title' => 'Portrait A',      'orientation' => 'portrait',  'size' => 'normal' ],
            [ 'image' => [ 'url' => $ph ], 'title' => 'Portrait B',      'orientation' => 'portrait',  'size' => 'normal' ],
            [ 'image' => [ 'url' => $ph ], 'title' => 'Landscape photo',   'orientation' => 'landscape', 'size' => 'normal' ],
            [ 'image' => [ 'url' => $ph ], 'title' => 'Small',          'orientation' => 'landscape', 'size' => 'small'  ],
            [ 'image' => [ 'url' => $ph ], 'title' => 'Tall portrait','orientation' => 'portrait',  'size' => 'large'  ],
        ];
    }

    /**
     * Retourne [col_span, row_span] selon le nombre de colonnes, orientation et taille.
     *
     * @param int    $cols        Colonnes de la grille (4|6|8)
     * @param string $orientation portrait|landscape
     * @param string $size        small|normal|large|hero
     * @return array [int $col_span, int $row_span]
     */
    public function get_cell_spans( $cols, $orientation, $size ) {
        // Table : [grid_cols][orientation][size] = [col_span, row_span]
        $table = [
            3 => [
                'portrait'  => [
                    'small'  => [ 1, 2 ],
                    'normal' => [ 1, 2 ],
                    'large'  => [ 1, 3 ],
                    'hero'   => [ 2, 3 ],
                ],
                'landscape' => [
                    'small'  => [ 2, 1 ],
                    'normal' => [ 2, 2 ],
                    'large'  => [ 3, 2 ],
                    'hero'   => [ 3, 3 ],
                ],
            ],
            4 => [
                'portrait'  => [
                    'small'  => [ 1, 2 ],
                    'normal' => [ 2, 2 ],
                    'large'  => [ 2, 3 ],
                    'hero'   => [ 2, 4 ],
                ],
                'landscape' => [
                    'small'  => [ 2, 1 ],
                    'normal' => [ 2, 2 ],
                    'large'  => [ 3, 2 ],
                    'hero'   => [ 4, 2 ],
                ],
            ],
            6 => [
                'portrait'  => [
                    'small'  => [ 1, 2 ],
                    'normal' => [ 2, 2 ],
                    'large'  => [ 2, 3 ],
                    'hero'   => [ 3, 4 ],
                ],
                'landscape' => [
                    'small'  => [ 2, 1 ],
                    'normal' => [ 3, 2 ],
                    'large'  => [ 4, 2 ],
                    'hero'   => [ 6, 3 ],
                ],
            ],
            8 => [
                'portrait'  => [
                    'small'  => [ 1, 2 ],
                    'normal' => [ 2, 2 ],
                    'large'  => [ 2, 3 ],
                    'hero'   => [ 4, 4 ],
                ],
                'landscape' => [
                    'small'  => [ 2, 1 ],
                    'normal' => [ 3, 2 ],
                    'large'  => [ 4, 2 ],
                    'hero'   => [ 6, 3 ],
                ],
            ],
        ];

        $cols = in_array( $cols, [ 3, 4, 6, 8 ] ) ? $cols : 6;
        $o    = isset( $table[ $cols ][ $orientation ] ) ? $orientation : 'landscape';
        $s    = isset( $table[ $cols ][ $o ][ $size ] )  ? $size        : 'normal';

        return $table[ $cols ][ $o ][ $s ];
    }

    /**
     * Mappe une valeur object-position vers transform-origin
     * pour que le zoom soit cohérent avec le cadrage.
     *
     * @param string $position ex: "top left", "center center"
     * @return string          ex: "left top", "center center"
     */
    public function get_transform_origin( $position ) {
        // object-position = "vertical horizontal" → transform-origin = "horizontal vertical"
        $map = [
            'top left'      => 'left top',
            'top center'    => 'center top',
            'top right'     => 'right top',
            'center left'   => 'left center',
            'center center' => 'center center',
            'center right'  => 'right center',
            'bottom left'   => 'left bottom',
            'bottom center' => 'center bottom',
            'bottom right'  => 'right bottom',
        ];
        return $map[ $position ] ?? 'center center';
    }

    /**
     * Génère le CSS de l'overlay (gère solid, gradient, full)
     */
    public function get_overlay_css( $style, $hex_color, $opacity ) {
        // Hex → r, g, b
        $hex = ltrim( $hex_color, '#' );
        if ( strlen( $hex ) === 3 ) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        if ( strlen( $hex ) !== 6 ) {
            $hex = '000000';
        }
        $r = hexdec( substr( $hex, 0, 2 ) );
        $g = hexdec( substr( $hex, 2, 2 ) );
        $b = hexdec( substr( $hex, 4, 2 ) );

        $full  = "rgba($r,$g,$b,$opacity)";
        $zero  = "rgba($r,$g,$b,0)";
        $half  = "rgba($r,$g,$b," . round( $opacity * 0.5, 2 ) . ")";

        switch ( $style ) {
            case 'solid':
                return "background:$full;";
            case 'full':
                return "background:linear-gradient(to bottom,$full 0%,$half 50%,$full 100%);";
            case 'gradient':
            default:
                return "background:linear-gradient(to top,$full 0%,$zero 65%);";
        }
    }

    /* ------------------------------------------------------------------ */
    /*  Render                                                              */
    /* ------------------------------------------------------------------ */

    protected function render() {
        $s = $this->get_settings_for_display();

        /**
         * Lets an add-on render another source mode. Return true when handled.
         *
         * @param bool       $handled  False by default.
         * @param array      $settings Widget settings.
         * @param Widget_Base $widget  This widget.
         */
        if ( apply_filters( 'mosaic_grid_gallery_pre_render', false, $s, $this ) ) {
            return;
        }

        $source_mode = $s['source_mode'] ?? 'images';

        if ( empty( $s['items'] ) ) {
            return;
        }

        $grid_cols         = isset( $s['grid_columns'] )                    ? intval( $s['grid_columns'] )                    : 6;
        $grid_cols_tablet  = isset( $s['grid_columns_tablet'] )             ? intval( $s['grid_columns_tablet'] )             : max( 2, (int) round( $grid_cols / 2 ) );
        $row_height        = isset( $s['grid_row_height']['size'] )         ? intval( $s['grid_row_height']['size'] )         : 100;
        $row_height_tablet = isset( $s['grid_row_height_tablet']['size'] )  ? intval( $s['grid_row_height_tablet']['size'] )  : (int) round( $row_height * 0.88 );
        $gap            = isset( $s['grid_gap']['size'] ) ? intval( $s['grid_gap']['size'] ) : 10;
        $radius         = isset( $s['border_radius']['size'] ) ? intval( $s['border_radius']['size'] ) : 14;
        $ovl_style      = $s['overlay_style']  ?? 'gradient';
        $ovl_color      = $s['overlay_color']  ?? '#000000';
        $ovl_opacity    = (float) ( $s['overlay_opacity']['size'] ?? 0.65 );
        $ovl_op_mobile  = (float) ( $s['overlay_opacity_mobile']['size'] ?? 0.50 );
        $enable_lb      = isset( $s['enable_lightbox'] ) && $s['enable_lightbox'] === 'yes';
        $dense          = isset( $s['grid_dense'] ) && $s['grid_dense'] === 'yes';

        $overlay_css    = $this->get_overlay_css( $ovl_style, $ovl_color, $ovl_opacity );
        $overlay_mobile = $this->get_overlay_css( $ovl_style, $ovl_color, $ovl_op_mobile );

        $wid = 'mosaic-grid-' . $this->get_id();

        // Pré-calcul spans tablette
        $tablet_cols       = $grid_cols_tablet;
        $tablet_row_height = $row_height_tablet;
        $tablet_cell_spans = [];

        foreach ( $s['items'] as $item ) {
            $t_orientation = $item['orientation']     ?? 'landscape';
            $t_size        = $item['size']             ?? 'normal';
            $t_height_mult = ( isset( $item['height_multiplier_tablet'] ) && $item['height_multiplier_tablet'] !== '' )
                ? floatval( $item['height_multiplier_tablet'] )
                : ( isset( $item['height_multiplier'] ) ? floatval( $item['height_multiplier'] ) : 1.0 );

            [ $t_col, $t_row ] = $this->get_cell_spans( $grid_cols, $t_orientation, $t_size );
            $t_row = max( 1, (int) ceil( $t_row * $t_height_mult ) );

            $ratio        = $grid_cols / $tablet_cols;
            $t_col_tablet = max( 1, min( $tablet_cols, (int) round( $t_col / $ratio ) ) );

            $tablet_cell_spans[ $item['_id'] ] = [ $t_col_tablet, $t_row ];
        }

        // Inline CSS
        $css = '';

        // Desktop
        $css .= "#$wid .mosaic-grid-grid{"
            . "grid-template-columns:repeat($grid_cols,1fr);"
            . "gap:{$gap}px;"
            . "grid-auto-rows:{$row_height}px;"
            . ( $dense ? 'grid-auto-flow:row dense;' : '' )
            . "}";
        $css .= "#$wid .mosaic-grid-cell{border-radius:{$radius}px;}";

        // Tablette (768px – 1024px) : per-item via .elementor-repeater-item-{id}
        $css .= "@media(min-width:768px) and (max-width:1366px){";
        $css .= "#$wid .mosaic-grid-grid{"
            . "grid-template-columns:repeat($tablet_cols,1fr);"
            . "grid-auto-rows:{$tablet_row_height}px;"
            . ( $dense ? 'grid-auto-flow:row dense;' : '' )
            . "}";
        foreach ( $tablet_cell_spans as $item_id => [ $tc, $tr ] ) {
            $css .= "#$wid .elementor-repeater-item-" . esc_attr( $item_id )
                . "{grid-column:span $tc!important;grid-row:span $tr!important;}";
        }
        $css .= "}";

        // Mobile — overlay opacité custom.
        // 1.5.14 : vraies accolades CSS, et !important car le voile porte son fond en style inline
        // (avant, la regle sortait sans accolades et, meme valide, aurait perdu contre le style inline).
        $css .= "@media(max-width:767px){"
            . "#$wid .mosaic-grid-overlay{" . rtrim( $overlay_mobile, ';' ) . '!important;}'
            . "}";

        // 1.0.4 : the per-widget rules go through wp_add_inline_style() on a source-less handle,
        // one per widget. When the widget renders after wp_head, WordPress prints it with the late styles.
        $inline_handle = 'nk-digital-mosaic-grid-gallery-' . $this->get_id();
        wp_register_style( $inline_handle, false, array(), MOSAIC_GRID_GALLERY_VERSION );
        wp_enqueue_style( $inline_handle );
        wp_add_inline_style( $inline_handle, wp_strip_all_tags( $css ) );

        ?>
        <div class="mosaic-grid-wrapper" id="<?php echo esc_attr( $wid ); ?>"<?php echo $dense ? ' data-mosaic-grid-dense="1"' : ''; ?>>
            <div class="mosaic-grid-grid">

                <?php foreach ( $s['items'] as $item ) :
                    $orientation      = $item['orientation']       ?? 'landscape';
                    $size             = $item['size']              ?? 'normal';
                    $title            = $item['title']             ?? '';
                    $img_url          = $item['image']['url']      ?? '';
                    $img_id           = $item['image']['id']       ?? 0;
                    $has_link         = ! empty( $item['link']['url'] );
                    $is_external      = ! empty( $item['link']['is_external'] );
                    $obj_position     = $item['object_position']   ?? 'center center';
                    $zoom_scale       = isset( $item['zoom_scale']['size'] ) ? floatval( $item['zoom_scale']['size'] ) : 1.0;
                    $height_mult      = isset( $item['height_multiplier'] ) ? floatval( $item['height_multiplier'] ) : 1.0;

                    [ $col_span, $row_span ] = $this->get_cell_spans( $grid_cols, $orientation, $size );

                    // Appliquer le multiplicateur de hauteur (arrondi au sup, min 1)
                    $row_span = max( 1, (int) ceil( $row_span * $height_mult ) );

                    $cell_style = "grid-column:span $col_span;grid-row:span $row_span;";

                    // CSS variables pour position, zoom et transform-origin
                    // (lues par .mosaic-grid-image en CSS, composées avec le hover)
                    $transform_origin = $this->get_transform_origin( $obj_position );
                    $zoom_val         = number_format( $zoom_scale, 2, '.', '' );
                    $cell_style      .= "--nk-img-pos:" . esc_attr( $obj_position ) . ";"
                                     . "--nk-img-zoom:" . esc_attr( $zoom_val ) . ";"
                                     . "--nk-img-origin:" . esc_attr( $transform_origin ) . ";";

                    // Image full size pour lightbox
                    $large_url = $img_url;
                    if ( $img_id ) {
                        $large = wp_get_attachment_image_src( $img_id, 'full' );
                        if ( $large ) {
                            $large_url = $large[0];
                        }
                    }

                    $classes = [ 'mosaic-grid-cell', 'elementor-repeater-item-' . $item['_id'] ];
                    if ( $enable_lb && ! $has_link ) {
                        $classes[] = 'mosaic-grid-lb-trigger';
                    }
                    if ( $has_link ) {
                        $classes[] = 'mosaic-grid-has-link';
                    }

                    $data = '';
                    if ( $enable_lb && ! $has_link && $large_url ) {
                        $data = ' data-lb-group="' . esc_attr( $wid ) . '"'
                              . ' data-lb-src="' . esc_url( $large_url ) . '"'
                              . ' data-lb-title="' . esc_attr( $title ) . '"';
                    }
                ?>
                    <div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"
                         style="<?php echo esc_attr( $cell_style ); ?>"
                         <?php echo $data; // phpcs:ignore WordPress.Security.EscapeOutput ?>>

                        <?php if ( $has_link ) : ?>
                            <a class="mosaic-grid-link-wrap"
                               href="<?php echo esc_url( $item['link']['url'] ); ?>"
                               <?php echo $is_external ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
                               aria-label="<?php echo esc_attr( $title ); ?>">
                        <?php endif; ?>

                        <?php if ( $img_id ) : ?>
                            <?php echo wp_get_attachment_image( $img_id, 'large', false, [
                                'class'   => 'mosaic-grid-image',
                                'alt'     => $title,
                                'loading' => 'lazy',
                            ] ); ?>
                        <?php elseif ( $img_url ) : ?>
                            <img class="mosaic-grid-image"
                                 src="<?php echo esc_url( $img_url ); ?>"
                                 alt="<?php echo esc_attr( $title ); ?>"
                                 loading="lazy">
                        <?php endif; ?>

                        <div class="mosaic-grid-overlay" style="<?php echo esc_attr( $overlay_css ); ?>"></div>

                        <?php if ( $title ) : ?>
                            <div class="mosaic-grid-title-wrap">
                                <span class="mosaic-grid-title"><?php echo esc_html( $title ); ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if ( $has_link ) : ?>
                            </a>
                        <?php endif; ?>

                    </div>
                <?php endforeach; ?>

            </div><!-- .mosaic-grid-grid -->
        </div><!-- .mosaic-grid-wrapper -->

        <?php if ( $enable_lb ) : ?>
            <div class="mosaic-grid-lightbox nk-lb-hidden"
                 id="<?php echo esc_attr( $wid ); ?>-lb"
                 role="dialog"
                 aria-modal="true"
                 aria-label="<?php esc_attr_e( 'Image viewer', 'nk-digital-mosaic-grid-gallery' ); ?>">
                <div class="nk-lb-backdrop"></div>
                <div class="nk-lb-container">
                    <button class="nk-lb-close" aria-label="<?php esc_attr_e( 'Close', 'nk-digital-mosaic-grid-gallery' ); ?>">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="28" height="28">
                            <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                        </svg>
                    </button>
                    <div class="nk-lb-img-wrap">
                        <div class="nk-lb-spinner"></div>
                        <img src="" alt="" class="nk-lb-img">
                    </div>
                    <p class="nk-lb-caption"></p>
                    <div class="nk-lb-nav">
                        <button class="nk-lb-prev" aria-label="Précédent">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="24" height="24">
                                <polyline points="15,18 9,12 15,6"/>
                            </svg>
                        </button>
                        <button class="nk-lb-next" aria-label="Suivant">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="24" height="24">
                                <polyline points="9,18 15,12 9,6"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php
    }


}
