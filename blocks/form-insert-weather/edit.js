import { __ } from '@wordpress/i18n';
export default function Edit({ attributes, setAttributes }) {
    return (
        <div className="weather-form">
            <h2>{__( 'Weather Form', 'stellar-weather' )}</h2>
            <div className="weather-form__content">
                <div className="weather-form__field">
                    <label for="location">Location</label>
                    <input type="text" name="location" id="location" placeholder="Enter location" value="" />
                </div>

                <div className="weather-form__field">
                    <label for="date">Date</label>
                    <input type="date" name="date" id="date" value="" />
                </div>

                <div className="weather-form__field">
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

                <button type="button" className="weather-form__button bg-[#35A97F] hover:bg-[#194E3B]">Submit</button>
            </div>
            <div className="weather-form__message"></div>
        </div>

    );
}
