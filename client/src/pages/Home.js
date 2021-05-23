import React, { useEffect, useState } from 'react';
import { AxiosInstance } from '../utils/AxiosInstance';
import { BrowserRouter as Router, Switch, Route, Link } from 'react-router-dom';

import ApiMap from '../utils/ApiMap';
import Search from '../components/Search';

function Home() {
    const [movies, setMovies] = useState([]);
    const [series, setSeries] = useState([]);

    const [errorMessages, setErrorMessages] = useState({
        movies: '',
        series: '',
    });

    const route = ApiMap.getEntryByType;

    function setErrorMessage(type, message) {
        setErrorMessages({
            ...errorMessages,
            ...{
                [type]: message,
            },
        });
    }

    useEffect(() => {
        AxiosInstance()
            .get(route, {
                params: {
                    type: 1,
                },
            })
            .then(
                response => {
                    setErrorMessage('series', '');
                    setSeries(response.data);
                },
                () => setErrorMessage('series', 'Could not fetch series.')
            );

        AxiosInstance()
            .get(route, {
                params: {
                    type: 0,
                },
            })
            .then(
                response => {
                    setErrorMessage('movies', '');
                    setMovies(response.data);
                },
                () => setErrorMessage('movies', 'Could not fetch movies.')
            );
    }, []);

    function mapList(list) {
        return list.map(item => (
            <div key={item.id}>
                <h3>
                    {`${item.release_year} `}
                    <Link to={`/entry/${item.id}`}>{item.name}</Link>
                </h3>
            </div>
        ));
    }

    return (
        <div>
            <Search
                searchStringParam={''}
                startDateParam={''}
                endDateParam={''}
                contributorsParam={[]}
                categoriesParam={[]}
            />
            {Object.values(errorMessages).map((errorMessage, i) => (
                <>
                    <span key={i} style={{ color: 'red' }}>
                        {errorMessage}
                    </span>
                    <br />
                </>
            ))}
            <h1>Home</h1>
            <div
                style={{
                    display: 'flex',
                }}
            >
                <div style={{ flex: '1' }}>
                    <h2>Movies</h2>
                    {mapList(movies)}
                </div>
                <div style={{ flex: '1' }}>
                    <h2>Series</h2>
                    {mapList(series)}
                </div>
            </div>
        </div>
    );
}

export default Home;
