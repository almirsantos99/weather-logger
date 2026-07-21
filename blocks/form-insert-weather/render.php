<form class="weather-form relative" action="" method="post">
	<h2><?php esc_html_e( 'Weather Form', 'weather' ); ?></h2>
	<div class="weather-form__content">
		<div class="weather-form__field">
			<label for="location">Location</label>
			<input type="text" name="location" id="location" placeholder="Enter location" value="" />
		</div>

		<div class="weather-form__field">
			<label for="date">Date</label>
			<input type="date" name="date" id="date" value="" max="<?php echo date('Y-m-d'); ?>" />
		</div>

		<div class="weather-form__field">
			<label for="weather">Weather</label>
			<select name="weather" id="weather">
				<option value="">Select</option>
				<option value="hail">Hail</option>
				<option value="hurricane">Hurricane</option>
				<option value="overcast">Overcast</option>
				<option value="rain">Rain</option>
				<option value="snow">Snow</option>
				<option value="sunny">Sunny</option>
				<option value="thunderstorm">Thunderstorm</option>
				<option value="tornado">Tornado</option>
			</select>
		</div>

		<button type="submit" class="btn weather-form__button bg-primary hover:bg-primary-dark">Submit</button>
	</div>
	<div class="weather-form__message"></div>
</form>
