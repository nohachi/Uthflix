import React, { useEffect, useState } from 'react';
import queryString from 'query-string';
import Search from '../components/Search';
import ApiMap from '../utils/ApiMap';
import AxiosInstance from '../utils/AxiosInstance';
import { useHistory } from 'react-router-dom';

function Home({ location }) {
    const params = queryString.parse(location.search);

    const [allContributors, setAllContributors] = useState([]);
    const [allCategories, setAllCategories] = useState([]);
    const [stringQuery, setStringQuery] = useState(params.q);

    const [contributors, setContributors] = useState(
        params['c[]'] ? params['c[]'] : []
    );

    const [categories, setCategories] = useState(
        params['g[]'] ? params['g[]'] : []
    );

    const [startDate, setStartDate] = useState(params.start);
    const [endDate, setEndDate] = useState(params.end);

    const [searchResults, setSearchResults] = useState([]);

    const [page, setPage] = useState(1);

    function search(p = 1) {
        const route = ApiMap.getSearch;

        let params = {};
        if (stringQuery) {
            params.q = stringQuery;
        }
        if (startDate) {
            params.start = startDate;
        }
        if (endDate) {
            params.end = endDate;
        }
        if (contributors.length) {
            params['c[]'] = contributors;
        }
        if (categories.length) {
            params['g[]'] = categories;
        }
        if (p) {
            params.page = p - 1;
        }

        console.log(params);

        AxiosInstance()
            .get(route, { params })
            .then(response => setSearchResults(response.data));
    }

    useEffect(() => search(), []);

    useEffect(() => {
        const route = ApiMap.getAllCategories;
        AxiosInstance()
            .get(route, { params: { type: 'categories' } })
            .then(response => setAllCategories(response.data));
    }, []);

    useEffect(() => {
        const route = ApiMap.getAllContributors;
        AxiosInstance()
            .get(route, { params: { type: 'contributors' } })
            .then(response => setAllContributors(response.data));
    }, []);

    function setPageController(value) {
        if (value < 1) {
            return;
        }
        setPage(value);
    }

    return (
        <div>
            <div>
                <h2>Results</h2>
                <b>Page: {page}</b>
                <br />
                <div>
                    <button
                        onClick={() => {
                            search(page - 1);
                            setPageController(page - 1);
                        }}
                    >
                        Previous Page
                    </button>
                    <button
                        onClick={() => {
                            search(page + 1);
                            setPageController(page + 1);
                        }}
                    >
                        Next Page
                    </button>
                </div>
                <br />
                {searchResults.map((result, i) => (
                    <div>
                        <span>{i + 1}. </span>
                        <a href={`/entry/${result.id}`}>{result.name}</a>
                    </div>
                ))}
            </div>
        </div>
    );
}

export default Home;
