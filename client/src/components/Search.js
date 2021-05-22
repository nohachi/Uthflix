import React, { useEffect, useState } from 'react';
import AxiosInstance from '../utils/AxiosInstance';
import ApiMap from '../utils/ApiMap';

function Navbar() {
    const [searchString, setSearchString] = useState('');

    const [allContributors, setAllContributors] = useState([]);
    const [allCategories, setAllCategories] = useState([]);

    const [contributors, setContributors] = useState([]);
    const [categories, setCategories] = useState([]);

    const [startDate, setStartDate] = useState('');
    const [endDate, setEndDate] = useState('');

    function addToList(state, setState, item) {
        setState([...state, item]);
    }

    function removeFromList(state, setState, index) {
        let newState = state;
        newState = newState.filter((v, i) => i !== index);
        setState(newState);
    }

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

    return (
        <div>
            <input
                type={'text'}
                placeholder={'Search'}
                value={searchString}
                onChange={({ target: { value } }) => setSearchString(value)}
            />
            <div>
                <span style={{ fontWeight: 'bold' }}>Start Date</span>
                <input
                    type={'number'}
                    value={startDate}
                    min={'1900'}
                    max={'2050'}
                    placeholder={'Start Date'}
                    onChange={({ target: { value } }) => setStartDate(value)}
                />
            </div>
            <div>
                <span style={{ fontWeight: 'bold' }}>End Date</span>
                <input
                    type={'number'}
                    value={endDate}
                    min={'1900'}
                    max={'2050'}
                    placeholder={'End Date'}
                    onChange={({ target: { value } }) => setEndDate(value)}
                />
            </div>
            <h3>Contributors</h3>
            <span style={{ fontWeight: 'bold' }}>Add Contributor</span>
            <br />
            <select
                onChange={({ target: { value } }) =>
                    addToList(
                        contributors,
                        setContributors,
                        allContributors[value]
                    )
                }
            >
                {allContributors.map((contributor, i) => (
                    <option value={i}>{contributor.name}</option>
                ))}
            </select>
            <ul>
                {contributors.map((contributor, i) => (
                    <li>
                        {contributor.name}{' '}
                        <button
                            onClick={() =>
                                removeFromList(contributors, setContributors, i)
                            }
                        >
                            Remove
                        </button>
                    </li>
                ))}
            </ul>

            <h3>Genres</h3>
            <span style={{ fontWeight: 'bold' }}>Add Genre</span>
            <br />
            <select
                onChange={({ target: { value } }) =>
                    addToList(categories, setCategories, allCategories[value])
                }
            >
                {allCategories.map((category, i) => (
                    <option value={i}>{category.name}</option>
                ))}
            </select>
            <ul>
                {categories.map((category, i) => (
                    <li>
                        {category.name}{' '}
                        <button
                            onClick={() =>
                                removeFromList(categories, setCategories, i)
                            }
                        >
                            Remove
                        </button>
                    </li>
                ))}
            </ul>

            <button>Search</button>
        </div>
    );
}

export default Navbar;
