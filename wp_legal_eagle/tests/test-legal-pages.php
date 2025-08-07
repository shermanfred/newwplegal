<?php

class Test_Legal_Pages extends WP_UnitTestCase {

    public function test_plugin_is_active() {
        $this->assertTrue( is_plugin_active( 'wp-legal-eagle/wp-legal-eagle.php' ) );
    }

    public function test_legalpages_class_exists() {
        $this->assertTrue( class_exists( 'legalPages' ) );
    }

    public function test_legalpages_instantiation() {
        $lp = new legalPages();
        $this->assertInstanceOf( 'legalPages', $lp );
    }

    public function test_eu_cookies_class_exists() {
        $this->assertTrue( class_exists( 'LP_EU_Cookies' ) );
    }

    public function test_eu_cookies_instantiation() {
        $euc = new LP_EU_Cookies();
        $this->assertInstanceOf( 'LP_EU_Cookies', $euc );
    }

    public function test_age_verification_class_exists() {
        $this->assertTrue( class_exists( 'LP_Age_Verification' ) );
    }

    public function test_age_verification_instantiation() {
        $av = new LP_Age_Verification();
        $this->assertInstanceOf( 'LP_Age_Verification', $av );
    }
}
