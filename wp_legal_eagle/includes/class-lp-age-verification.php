<?php

if (! defined('ABSPATH') ) { exit;
}

class LP_Age_Verification {

    public function __construct() {
        add_action('wp_head', array($this, 'disable_legal_pages_adults'));
        $general = get_option('lp_general');
        if(isset($general['is_adult']) && $general['is_adult'] == 1 && !isset($_COOKIE['is_user_adult'])) {
            add_action('wp_enqueue_scripts', array($this , 'lp_is_adult_scripts'));
            add_action('wp_footer', array($this , 'print_is_adult_popup' ));
        }
        $this->add_actions();
    }

    public function disable_legal_pages_adults()
    {
        $post_id = get_the_ID();
        $general = get_option('lp_general');
        $adult_value = get_option("lp_eu_adult_page_enable_".$post_id);
        $age_vefi_popup_setting = get_option('_lp_require_for');
        if(   trim($adult_value) != "" ) {
            if($adult_value == 'ON' && !isset($_COOKIE['is_user_adult']) )
            {
                add_action('wp_enqueue_scripts', array($this , 'lp_is_adult_scripts'));
                add_action('wp_footer', array($this , 'print_is_adult_popup' ));
            }

        }  else  {
            $general = get_option('lp_general');
            $age_vefi_popup_setting = get_option('_lp_require_for');
            if(isset($general['is_adult']) && $general['is_adult'] == 1 && !isset($_COOKIE['is_user_adult']) ) {
                add_action('wp_enqueue_scripts', array($this , 'lp_is_adult_scripts'));
                add_action('wp_footer', array($this , 'print_is_adult_popup' ));
            }
        }
    }

    public function print_is_adult_popup()
    {
        load_template( dirname( dirname( __FILE__ ) ) . '/templates/wp_legalpages_print_is_adult_popup.php' );
    }

    public function lp_is_adult_scripts()
    {
        add_thickbox();
    }

    private function add_actions()
    {
        $_lp_require_for = get_option('_lp_require_for');
        if($_lp_require_for == 'site')
        {
            add_action( 'wp_footer', array( $this, 'verify_overlay' ) );
        }

        add_action( 'the_content', array( $this, 'restrict_content' ) );

        add_action( 'template_redirect', array( $this, 'verify' ) );

        if ($this->lp_confirmation_required() ) {

            add_action( 'register_form', 'lp_register_form' );

            add_action( 'register_post', 'lp_register_check', 10, 3 );

        }
    }

    public function verify_overlay() {

        if ( !$this->lp_needs_verification() ) {
            return;
        }

        if ( get_option( 'lp_accept_terms' ) != '1' ) {
            return;
        }

        // This function is in the main plugin class. This will need to be addressed.
        //$this->lp_enqueue_editor();
        ?>

        <div id="lp-overlay-wrap">

            <?php do_action( 'lp_before_modal' ); ?>

            <div id="lp-overlay">

                <h1><?php esc_html_e( $this->lp_get_the_heading() ); ?></h1>

                <?php if ( $this->lp_get_the_desc() )
                    echo '<p>' . esc_html( $this->lp_get_the_desc() ). '</p>'; ?>

                <?php do_action( 'lp_before_form' ); ?>

                <?php $this->lp_verify_form(); ?>

                <?php do_action( 'lp_after_form' ); ?>

            </div>

            <?php do_action( 'lp_after_modal' ); ?>

        </div>
    <?php }

    function lp_age_verification(){

        $return = true;

        if ( get_option( 'lp_age_verification') == 'yes' )
            $return = true;
        return (bool) apply_filters( 'lp_age_verification', $return );



    }


    public function restrict_content( $content ) {

        if ( !$this->lp_only_content_restricted() ) {
            return $content;
        }

        if ( is_singular() ) {
            return $content;
        }

        if ( !$this->lp_content_is_restricted() ) {
            return $content;
        }

        return sprintf( apply_filters( 'lp_restricted_content_message', __( 'You must be atleast {age} years of age to view this content.', 'wplegalpages' ) . ' <a href="%2s">' . __( 'Please verify your age', 'wplegalpages' ) . '</a>.' ),
            esc_html( $this->lp_get_minimum_age() ),
            esc_url( get_permalink( get_the_ID() ) )
        );
    }


    function lp_the_heading() {

        echo $this->lp_get_the_heading();
    }

    function lp_the_desc() {

        echo $this->lp_get_the_desc();
    }

    public function verify() {

        if ( ! isset( $_POST['lp-nonce'] ) || ! wp_verify_nonce( $_POST['lp-nonce'], 'verify-age' ) )
            return;

        $redirect_url = remove_query_arg( array( 'wplegalpages', 'verify-error' ), wp_get_referer() );

        $is_verified  = false;

        $error = 1;

        $input_type   = $this->lp_get_input_type();

        switch ( $input_type ) {


            case 'checkbox' :

                if ( isset( $_POST['lp_verify_confirm'] ) && (int) $_POST['lp_verify_confirm'] == 1 )
                    $is_verified = true;
                else
                    $error = 2;

                break;

            default :

                if ( checkdate( (int) $_POST['lp_verify_m'], (int) $_POST['lp_verify_d'], (int) $_POST['lp_verify_y'] ) ) :

                    $age = $this->lp_get_visitor_age( $_POST['lp_verify_y'], $_POST['lp_verify_m'], $_POST['lp_verify_d'] );

                    if ( $age >= $this->lp_get_minimum_age() )
                        $is_verified = true;
                    else
                        $error = 3;

                else :

                    $error = 4;

                endif;

                break;
        }

        $is_verified = apply_filters( 'lp_passed_verify', $is_verified );

        if ( $is_verified == true ) :

            do_action( 'lp_was_verified' );

            if ( isset( $_POST['lp_verify_remember'] ) )
                $cookie_duration = time() +  ( $this->lp_get_cookie_duration() * 60 );
            else
                $cookie_duration = 0;

            setcookie( 'wplegalpages', 1, $cookie_duration, COOKIEPATH, COOKIE_DOMAIN, false );

            wp_redirect( esc_url_raw( $redirect_url ) . '?wplegalpages=' . wp_create_nonce( 'wplegalpages' ) );
            exit;

        else :

            do_action( 'lp_was_not_verified' );

            wp_redirect( esc_url_raw( add_query_arg( 'verify-error', $error, $redirect_url ) ) );
            exit;

        endif;
    }



    function lp_needs_verification() {


        $return = true;


        if ( $this->lp_only_content_restricted() ) :

            $return = false;


            if ( is_singular() && $this->lp_content_is_restricted() )
                $return = true;

        endif;


        $nonce = ( isset( $_REQUEST['wplegalpages'] ) ) ? $_REQUEST['wplegalpages'] : '';

        if ( wp_verify_nonce( $nonce, 'wplegalpages' ) )
            $return = false;


        if ( get_option( '_lp_always_verify', 'guests' ) == 'guests' && is_user_logged_in() )
            $return = false;


        if ( isset( $_COOKIE['wplegalpages'] ) )
            $return = false;

        return (bool) apply_filters( 'lp_needs_verification', $return );
    }


    function lp_content_is_restricted( $id = null ) {

        if ( is_null( $id ) ) {
            $id = get_the_ID();
        }

        $is_restricted = ( 1 == get_post_meta( $id, '_lp_needs_verify', true ) ) ? true : false;

        $is_restricted = apply_filters( 'lp_is_restricted', $is_restricted, $id );

        return $is_restricted;
    }


    function lp_get_the_heading() {
          $find = array('{age}');
          $replace = array($this->lp_get_minimum_age());
          $str = get_option( '_lp_heading', __( 'You must be atleast {age} years of age to visit this site.', 'wplegalpages' ) );
          $strre=str_replace($find, $replace, $str);
//        $age = array("age" => $this->lp_get_minimum_age());
        return sprintf( apply_filters( 'lp_heading', $strre ) );
    }

    function lp_get_the_desc() {

        $desc = apply_filters( 'lp_description', get_option( '_lp_description', __( 'Please verify your age', 'wplegalpages' ) ) );

        if ( ! empty( $desc ) )
            return $desc;
        else
            return false;
    }

    function lp_get_input_type() {

        return apply_filters( 'lp_input_type', get_option( '_lp_input_type', 'dropdowns' ) );
    }


    function lp_get_minimum_age() {

        $minimum_age = get_option( '_lp_minimum_age', 21 );

        $minimum_age = apply_filters( 'lp_minimum_age', $minimum_age );

        return (int) $minimum_age;
    }


    function lp_get_visitor_age( $year, $month, $day ) {

        $age = 0;

        $birthday = new DateTime( $year . '-' . $month . '-' . $day );

        $phpversion = phpversion();

        if ( $phpversion >= '5.3' ) :

            $current  = new DateTime( current_time( 'mysql' ) );
            $age      = $birthday->diff( $current );
            $age      = $age->format( '%y' );

        else :

            list( $year, $month, $day ) = explode( '-', $birthday->format( 'Y-m-d' ) );

            $year_diff  = date_i18n( 'Y' ) - $year;
            $month_diff = date_i18n( 'm' ) - $month;
            $day_diff   = date_i18n( 'd' ) - $day;

            if ( $month_diff < 0 )
                $year_diff--;
            elseif ( ( $month_diff == 0 ) && ( $day_diff < 0 ) )
                $year_diff--;

            $age = $year_diff;

        endif;

        return (int) $age;
    }



    function lp_get_cookie_duration() {

        $cookie_duration = get_option( '_lp_cookie_duration', 720 );

        $cookie_duration = (int) apply_filters( 'lp_cookie_duration', $cookie_duration );

        return $cookie_duration;
    }


    function lp_only_content_restricted() {

        $only_content_restricted = ( 'content' == get_option( '_lp_require_for' ) ) ? true : false;


        $only_content_restricted = apply_filters( 'lp_only_content_restricted', $only_content_restricted );

        return (bool) $only_content_restricted;
    }



    function lp_verify_form() {

        echo $this->lp_get_verify_form();
    }


    function lp_get_verify_form() {

        $input_type = $this->lp_get_input_type();

        $submit_button_label = apply_filters( 'lp_form_submit_label', __( 'VERIFY AGE &raquo;', 'wplegalpages' ) );

        $form = '';

        $form .= '<form id="lp_verify_form" action="' . esc_url( home_url( '/' ) ) . '" method="post">';



        $error = ( isset( $_GET['verify-error'] ) ) ? $_GET['verify-error'] : false;

        if ( $error ) :


            $error_string = apply_filters( 'lp_error_text_general', __( 'Sorry, something must have gone wrong. Please try again', 'wplegalpages' ) );


            if ( $error == 2 )
                $error_string = apply_filters( 'lp_error_text_not_checked', __( 'Check the box to confirm your age before continuing', 'wplegalpages' ) );


            if ( $error == 3 )
                $error_string = apply_filters( 'lp_error_text_too_young', __( 'Sorry, it doesn\'t look like you\'re old enough', 'wplegalpages' ) );


            if ( $error == 4 )
                $error_string = apply_filters( 'lp_error_text_bad_date', __( 'Please enter a valid date', 'wplegalpages' ) );

            $form .= '<p class="error">' . esc_html( $error_string ) . '</p>';

        endif;

        do_action( 'lp_form_before_inputs' );


        $form .= wp_nonce_field( 'verify-age', 'lp-nonce' );

        switch ( $input_type ) {


            case 'dropdowns' :

                $form .= '<p><select name="lp_verify_m" id="lp_verify_m">';

                foreach ( range( 1, 12 ) as $month ) :

                    $month_name = date( 'F', mktime( 0, 0, 0, $month, 1 ) );

                    $form .= '<option value="' . $month . '">' . $month_name . '</option>';

                endforeach;

                $form .= '</select> - <select name="lp_verify_d" id="lp_verify_d">';

                foreach ( range( 1, 31 ) as $day ) :

                    $form .= '<option value="' . $day . '">' . esc_html( zeroise( $day, 2 ) ) . '</option>';

                endforeach;

                $form .= '</select> - <select name="lp_verify_y" id="lp_verify_y">';

                foreach ( range( 1910, date( 'Y' ) ) as $year ) :

                    $selected = ( $year == date( 'Y' ) ) ? 'selected="selected"' : '';

                    $form .= '<option value="' . $year . '" ' . $selected . '>' . $year . '</option>';

                endforeach;

                $form .= '</select></p>';

                break;


            case 'inputs' :

                $form .= '<p><input type="text" name="lp_verify_m" id="lp_verify_m" maxlength="2" value="" placeholder="MM" /> - <input type="text" name="lp_verify_d" id="lp_verify_d" maxlength="2" value="" placeholder="DD" /> - <input type="text" name="lp_verify_y" id="lp_verify_y" maxlength="4" value="" placeholder="YYYY" /></p>';

                break;


            case 'checkbox' :

                $form .= '<p><label for="lp_verify_confirm"><input type="checkbox" name="lp_verify_confirm" id="lp_verify_confirm" value="1" /> ';

                $form .= esc_html( sprintf( apply_filters( 'lp_confirm_text', __( 'I am at least %s years old', 'wplegalpages' ) ), $this->lp_get_minimum_age() ) ) . '</label></p>';

                break;

        };

        do_action( 'lp_form_after_inputs' );

        $form .= '<p class="submit"><label for="lp_verify_remember"><input type="checkbox" name="lp_verify_remember" id="lp_verify_remember" value="1" /> ' . esc_html__( 'Remember me', 'wplegalpages' ) . '</label>' ;

        $form .= '<input type="submit" name="lp_verify" id="lp_verify" value="' . esc_attr( $submit_button_label ) . '" /></p>';

        $form .= '</form>';

        return apply_filters( 'lp_verify_form', $form );
    }



    function lp_confirmation_required() {

        if ( get_option( '_lp_membership', 1 ) == 1 )
        {
            $return = true;
        }
        else{
            $return = false;
        }

        return (bool) apply_filters( 'lp_confirmation_required', $return );
    }


    function lp_register_form() {

        $text = '<p class="wplegalpages"><label for="_lp_confirm_age"><input type="checkbox" name="_lp_confirm_age" id="_lp_confirm_age" value="1" /> ';

        $text .= esc_html( sprintf( apply_filters( 'lp_registration_text', __( 'I am at least %s years old', 'wplegalpages' ) ), $this->lp_get_minimum_age() ) );

        $text .= '</label></p><br />';

        echo $text;
    }

    public static function settings_page() {
        include_once dirname( dirname( __FILE__ ) ) . '/ageVerify.php';
    }
}
