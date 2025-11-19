<?php
/**
 * Team Member Card Widget
 *
 * Elementor widget that displays a team member card with customizable fields.
 *
 * @since 1.0.0
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Team_Member_Card_Widget extends \Elementor\Widget_Base {

    /**
     * Get widget name.
     *
     * @since 1.0.0
     * @return string Widget name.
     */
    public function get_name() {
        return 'team_member_card';
    }

    /**
     * Get widget title.
     *
     * @since 1.0.0
     * @return string Widget title.
     */
    public function get_title() {
        return esc_html__( 'Team Member Card', 'team-member-card-widget' );
    }

    /**
     * Get widget icon.
     *
     * @since 1.0.0
     * @return string Widget icon.
     */
    public function get_icon() {
        return 'eicon-person';
    }

    /**
     * Get widget categories.
     *
     * @since 1.0.0
     * @return array Widget categories.
     */
    public function get_categories() {
        return array( 'general' );
    }

    /**
     * Get widget keywords.
     *
     * @since 1.0.0
     * @return array Widget keywords.
     */
    public function get_keywords() {
        return array( 'team', 'member', 'card', 'profile', 'person', 'staff' );
    }

    /**
     * Register widget controls.
     *
     * @since 1.0.0
     */
    protected function register_controls() {
        // Content Section
        $this->start_controls_section(
            'content_section',
            array(
                'label' => esc_html__( 'Team Member', 'team-member-card-widget' ),
                'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
            )
        );

        // Name field
        $this->add_control(
            'member_name',
            array(
                'label'       => esc_html__( 'Name', 'team-member-card-widget' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__( 'John Doe', 'team-member-card-widget' ),
                'placeholder' => esc_html__( 'Enter team member name', 'team-member-card-widget' ),
                'label_block' => true,
            )
        );

        // Role field
        $this->add_control(
            'member_role',
            array(
                'label'       => esc_html__( 'Role', 'team-member-card-widget' ),
                'type'        => \Elementor\Controls_Manager::TEXT,
                'default'     => esc_html__( 'Senior Developer', 'team-member-card-widget' ),
                'placeholder' => esc_html__( 'Enter team member role', 'team-member-card-widget' ),
                'label_block' => true,
            )
        );

        // Bio field
        $this->add_control(
            'member_bio',
            array(
                'label'       => esc_html__( 'Bio', 'team-member-card-widget' ),
                'type'        => \Elementor\Controls_Manager::TEXTAREA,
                'default'     => esc_html__( 'A passionate developer with over 10 years of experience in creating amazing web applications.', 'team-member-card-widget' ),
                'placeholder' => esc_html__( 'Enter team member bio', 'team-member-card-widget' ),
                'rows'        => 5,
            )
        );

        // Photo field
        $this->add_control(
            'member_photo',
            array(
                'label'   => esc_html__( 'Photo', 'team-member-card-widget' ),
                'type'    => \Elementor\Controls_Manager::MEDIA,
                'default' => array(
                    'url' => \Elementor\Utils::get_placeholder_image_src(),
                ),
            )
        );

        // LinkedIn URL field
        $this->add_control(
            'member_linkedin',
            array(
                'label'       => esc_html__( 'LinkedIn URL', 'team-member-card-widget' ),
                'type'        => \Elementor\Controls_Manager::URL,
                'placeholder' => esc_html__( 'https://www.linkedin.com/in/username', 'team-member-card-widget' ),
                'default'     => array(
                    'url'         => '',
                    'is_external' => true,
                    'nofollow'    => false,
                ),
                'label_block' => true,
            )
        );

        $this->end_controls_section();

        // Style Section - Card
        $this->start_controls_section(
            'style_card_section',
            array(
                'label' => esc_html__( 'Card', 'team-member-card-widget' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'card_background',
            array(
                'label'     => esc_html__( 'Background Color', 'team-member-card-widget' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => array(
                    '{{WRAPPER}} .team-member-card' => 'background-color: {{VALUE}};',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            array(
                'name'     => 'card_border',
                'selector' => '{{WRAPPER}} .team-member-card',
            )
        );

        $this->add_control(
            'card_border_radius',
            array(
                'label'      => esc_html__( 'Border Radius', 'team-member-card-widget' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'default'    => array(
                    'top'    => 10,
                    'right'  => 10,
                    'bottom' => 10,
                    'left'   => 10,
                    'unit'   => 'px',
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .team-member-card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Box_Shadow::get_type(),
            array(
                'name'     => 'card_box_shadow',
                'selector' => '{{WRAPPER}} .team-member-card',
            )
        );

        $this->add_control(
            'card_padding',
            array(
                'label'      => esc_html__( 'Padding', 'team-member-card-widget' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', 'em', '%' ),
                'default'    => array(
                    'top'    => 30,
                    'right'  => 30,
                    'bottom' => 30,
                    'left'   => 30,
                    'unit'   => 'px',
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .team-member-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->end_controls_section();

        // Style Section - Image
        $this->start_controls_section(
            'style_image_section',
            array(
                'label' => esc_html__( 'Image', 'team-member-card-widget' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'image_size',
            array(
                'label'      => esc_html__( 'Image Size', 'team-member-card-widget' ),
                'type'       => \Elementor\Controls_Manager::SLIDER,
                'size_units' => array( 'px' ),
                'range'      => array(
                    'px' => array(
                        'min' => 50,
                        'max' => 300,
                    ),
                ),
                'default'    => array(
                    'size' => 150,
                    'unit' => 'px',
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .team-member-photo img' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ),
            )
        );

        $this->add_control(
            'image_border_radius',
            array(
                'label'      => esc_html__( 'Border Radius', 'team-member-card-widget' ),
                'type'       => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => array( 'px', '%' ),
                'default'    => array(
                    'top'    => 50,
                    'right'  => 50,
                    'bottom' => 50,
                    'left'   => 50,
                    'unit'   => '%',
                ),
                'selectors'  => array(
                    '{{WRAPPER}} .team-member-photo img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ),
            )
        );

        $this->end_controls_section();

        // Style Section - Name
        $this->start_controls_section(
            'style_name_section',
            array(
                'label' => esc_html__( 'Name', 'team-member-card-widget' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'name_color',
            array(
                'label'     => esc_html__( 'Color', 'team-member-card-widget' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#333333',
                'selectors' => array(
                    '{{WRAPPER}} .team-member-name' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'name_typography',
                'selector' => '{{WRAPPER}} .team-member-name',
            )
        );

        $this->end_controls_section();

        // Style Section - Role
        $this->start_controls_section(
            'style_role_section',
            array(
                'label' => esc_html__( 'Role', 'team-member-card-widget' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'role_color',
            array(
                'label'     => esc_html__( 'Color', 'team-member-card-widget' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#666666',
                'selectors' => array(
                    '{{WRAPPER}} .team-member-role' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'role_typography',
                'selector' => '{{WRAPPER}} .team-member-role',
            )
        );

        $this->end_controls_section();

        // Style Section - Bio
        $this->start_controls_section(
            'style_bio_section',
            array(
                'label' => esc_html__( 'Bio', 'team-member-card-widget' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'bio_color',
            array(
                'label'     => esc_html__( 'Color', 'team-member-card-widget' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#777777',
                'selectors' => array(
                    '{{WRAPPER}} .team-member-bio' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'bio_typography',
                'selector' => '{{WRAPPER}} .team-member-bio',
            )
        );

        $this->end_controls_section();

        // Style Section - LinkedIn Button
        $this->start_controls_section(
            'style_linkedin_section',
            array(
                'label' => esc_html__( 'LinkedIn Button', 'team-member-card-widget' ),
                'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
            )
        );

        $this->add_control(
            'linkedin_bg_color',
            array(
                'label'     => esc_html__( 'Background Color', 'team-member-card-widget' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#0077b5',
                'selectors' => array(
                    '{{WRAPPER}} .team-member-linkedin' => 'background-color: {{VALUE}};',
                ),
            )
        );

        $this->add_control(
            'linkedin_text_color',
            array(
                'label'     => esc_html__( 'Text Color', 'team-member-card-widget' ),
                'type'      => \Elementor\Controls_Manager::COLOR,
                'default'   => '#ffffff',
                'selectors' => array(
                    '{{WRAPPER}} .team-member-linkedin' => 'color: {{VALUE}};',
                ),
            )
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            array(
                'name'     => 'linkedin_typography',
                'selector' => '{{WRAPPER}} .team-member-linkedin',
            )
        );

        $this->end_controls_section();
    }

    /**
     * Render widget output on the frontend.
     *
     * @since 1.0.0
     */
    protected function render() {
        $settings = $this->get_settings_for_display();

        // Sanitize and prepare data
        $name     = ! empty( $settings['member_name'] ) ? esc_html( $settings['member_name'] ) : '';
        $role     = ! empty( $settings['member_role'] ) ? esc_html( $settings['member_role'] ) : '';
        $bio      = ! empty( $settings['member_bio'] ) ? wp_kses_post( wpautop( $settings['member_bio'] ) ) : '';
        $photo    = ! empty( $settings['member_photo']['url'] ) ? esc_url( $settings['member_photo']['url'] ) : '';
        $linkedin = ! empty( $settings['member_linkedin']['url'] ) ? esc_url( $settings['member_linkedin']['url'] ) : '';

        // Get link attributes for LinkedIn
        $target   = $settings['member_linkedin']['is_external'] ? '_blank' : '_self';
        $nofollow = $settings['member_linkedin']['nofollow'] ? 'nofollow' : '';

        ?>
        <div class="team-member-card">
            <?php if ( $photo ) : ?>
                <div class="team-member-photo">
                    <img src="<?php echo $photo; ?>" alt="<?php echo $name; ?>">
                </div>
            <?php endif; ?>

            <div class="team-member-content">
                <?php if ( $name ) : ?>
                    <h3 class="team-member-name"><?php echo $name; ?></h3>
                <?php endif; ?>

                <?php if ( $role ) : ?>
                    <p class="team-member-role"><?php echo $role; ?></p>
                <?php endif; ?>

                <?php if ( $bio ) : ?>
                    <div class="team-member-bio"><?php echo $bio; ?></div>
                <?php endif; ?>

                <?php if ( $linkedin ) : ?>
                    <a href="<?php echo $linkedin; ?>" 
                       class="team-member-linkedin" 
                       target="<?php echo esc_attr( $target ); ?>" 
                       rel="<?php echo esc_attr( $nofollow ); ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" style="vertical-align: middle; margin-right: 5px;">
                            <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                        </svg>
                        <?php echo esc_html__( 'Connect on LinkedIn', 'team-member-card-widget' ); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }

    /**
     * Render widget output in the editor.
     *
     * @since 1.0.0
     */
    protected function content_template() {
        ?>
        <#
        var name = settings.member_name ? settings.member_name : '';
        var role = settings.member_role ? settings.member_role : '';
        var bio = settings.member_bio ? settings.member_bio : '';
        var photo = settings.member_photo.url ? settings.member_photo.url : '';
        var linkedin = settings.member_linkedin.url ? settings.member_linkedin.url : '';
        var target = settings.member_linkedin.is_external ? '_blank' : '_self';
        var nofollow = settings.member_linkedin.nofollow ? 'nofollow' : '';
        #>
        <div class="team-member-card">
            <# if ( photo ) { #>
                <div class="team-member-photo">
                    <img src="{{ photo }}" alt="{{ name }}">
                </div>
            <# } #>

            <div class="team-member-content">
                <# if ( name ) { #>
                    <h3 class="team-member-name">{{{ name }}}</h3>
                <# } #>

                <# if ( role ) { #>
                    <p class="team-member-role">{{{ role }}}</p>
                <# } #>

                <# if ( bio ) { #>
                    <div class="team-member-bio">{{{ bio }}}</div>
                <# } #>

                <# if ( linkedin ) { #>
                    <a href="{{ linkedin }}" 
                       class="team-member-linkedin" 
                       target="{{ target }}" 
                       rel="{{ nofollow }}">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" style="vertical-align: middle; margin-right: 5px;">
                            <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                        </svg>
                        <?php echo esc_html__( 'Connect on LinkedIn', 'team-member-card-widget' ); ?>
                    </a>
                <# } #>
            </div>
        </div>
        <?php
    }
}
