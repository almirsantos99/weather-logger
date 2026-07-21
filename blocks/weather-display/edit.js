import { __ } from '@wordpress/i18n';
import { TextControl, PanelBody } from '@wordpress/components';
import { InspectorControls } from '@wordpress/block-editor';
import { useEffect, useState } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';

export default function Edit({ attributes, setAttributes }) {
    const { date, location, weather } = attributes;
    const [data, setData] = useState([]);
    const [error, setError] = useState(null);

    useEffect(() => {
        apiFetch({
            path: `/weather/v1/get?date=${date}&location=${location}&weather=${weather}`
        })
        .then((res) => {
            setData(res);
            setError(null);
        })
        .catch(() => {
            setError(__('Error fetching weather data.', 'stellar-weather'));
        });
    }, [date, location, weather]);

    return (
        <>
            <InspectorControls>
                <PanelBody title={__('Query Filters', 'stellar-weather')}>
                    <TextControl
                        label={__('Date', 'stellar-weather')}
                        type="date"
                        value={date}
                        onChange={(value) => setAttributes({ date: value })}
                    />
                    <TextControl
                        label={__('Location', 'stellar-weather')}
                        value={location}
                        onChange={(value) => setAttributes({ location: value })}
                    />
                    <TextControl
                        label={__('Weather Condition', 'stellar-weather')}
                        value={weather}
                        onChange={(value) => setAttributes({ weather: value })}
                    />
                </PanelBody>
            </InspectorControls>

            <div className="weather-list">
                {error && <p className="weather-no-results">{error}</p>}
                {data && data.dates && data.dates.length === 0 && (
                    <p className="weather-no-results">No weather entries found.</p>
                )}
                {data && data.dates && data.dates.length > 0 && (
                    <div className="weather-list__content">
                        <h2 className="text-2xl font-bold mb-4">Weather List</h2>
                        <table className="weather-table">
                            <thead>
                                    <tr>
                                        <th>{__('Location', 'stellar-weather')}</th>
                                        <th>{__('Date', 'stellar-weather')}</th>
                                        <th>{__('Weather', 'stellar-weather')}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {data.dates.map((entry, index) => (
                                        <tr key={index}>
                                            <td className="font-bold">
                                                {entry.location.charAt(0).toUpperCase() + entry.location.slice(1)}
                                            </td>
                                            <td className="">
                                                {entry.date}
                                            </td>
                                            <td className="">
                                                {entry.weather.charAt(0).toUpperCase() + entry.weather.slice(1)}
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                        </table>
                    </div>
                    
                )}
                {data && data.dates && data.dates.length > 0 && data.max_pages > 1 && (
                    <div className="weather-list__pagination">
                        <button className="weather-list__prev weather-admin" disabled>Previous</button>
                        <button className="weather-list__next weather-admin" disabled>Next</button>
                    </div>
                )}
            </div>
        </>
    );
}
