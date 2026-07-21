<?php

namespace Weather\Tests;

use Weather\Tests\WeatherTestCase;
use Weather\Bootstrap\Weather;

class BootstrapTest extends WeatherTestCase {

	public function test_is_initialized() {
		$instance = Weather::instance();

		$this->assertInstanceOf( Weather::class, $instance );
	}
}

