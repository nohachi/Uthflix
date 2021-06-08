import React, { useEffect, useState } from 'react';
import AxiosInstance from '../utils/AxiosInstance';
import ApiMap from '../utils/ApiMap';

function CompanyPanel() {
    const [newEntry, setNewEntry] = useState({
        entryName: '',
        releaseYear: '',
        duration: '',
        seasons: '',
        episodes: '',
        summary: '',
        genres: [],
        contributors: [],
        newContributors: [],
    });

    const [error, setError] = useState({
        newEntry: '',
        updateEntry: '',
        deleteEntry: '',
    });
    const [genreList, setGenreList] = useState([]);
    const [contributorList, setContributorList] = useState([]);
    const [newContributor, setNewContributor] = useState({
        name: '',
        type: '',
    });

    function resetNewEntry() {
        setNewEntry({
            entryName: '',
            releaseYear: '',
            duration: '',
            seasons: '',
            episodes: '',
            summary: '',
            genres: [],
            contributors: [],
            newContributors: [],
        });
    }

    function removeListItemFromState(prop, item) {
        let newList = newEntry[prop];
        newList = newList.filter(e => e !== item);
        new setNewEntry({ ...newEntry, ...{ [prop]: newList } });
    }

    function addListItemFromState(prop, item) {
        let listState = newEntry[prop];
        listState.push(item);
        setNewEntry({ ...newEntry, ...{ [prop]: listState } });
    }

    function submitEntry(event) {
        event.preventDefault();

        let data = newEntry;
        data.contributors = data.contributors.map(contributor => {
            return {
                id: contributorList[contributor.index].id,
                type: contributor.type,
            };
        });

        const route = ApiMap.companyPostEntry;
        AxiosInstance()
            .post(route, data, { withCredentials: true })
            .then(
                () => {
                    resetNewEntry();
                    setError({ ...error, newEntry: '' });
                },
                () =>
                    setError({ ...error, newEntry: 'Could not add new entry.' })
            );
    }

    function updateNewEntryProp(prop, value) {
        setNewEntry({ ...newEntry, ...{ [prop]: value } });
    }

    function updateNewContributorProp(prop, value) {
        setNewContributor({ ...newContributor, ...{ [prop]: value } });
    }

    useEffect(() => {
        const route = ApiMap.getAllCategories;
        AxiosInstance()
            .get(route, {
                params: { type: 'categories' },
                withCredentials: true,
            })
            .then(
                response => setGenreList(response.data),
                () => setGenreList([])
            );
    }, []);

    useEffect(() => {
        const route = ApiMap.getAllContributors;
        AxiosInstance()
            .get(route, {
                params: { type: 'contributors' },
                withCredentials: true,
            })
            .then(
                response => setContributorList(response.data),
                () => setContributorList([])
            );
    }, []);

    return (
        <div>
            <div>
                {Object.values(error).map(e => (
                    <span style={{ color: 'red' }}>{e}</span>
                ))}
            </div>
            <div>
                <h2>New Entry</h2>
                <form>
                    <div>
                        <label htmlFor={'entryName'}>Entry Name</label>
                        <br />
                        <input
                            id={'entryName'}
                            type={'text'}
                            value={newEntry.entryName}
                            onChange={({ target: { value } }) =>
                                updateNewEntryProp('entryName', value)
                            }
                        />
                    </div>
                    <div>
                        <label htmlFor={'releaseYear'}>Release Year</label>
                        <br />
                        <input
                            id={'releaseYear'}
                            type={'number'}
                            min={'1900'}
                            max={'2050'}
                            value={newEntry.releaseYear}
                            onChange={({ target: { value } }) =>
                                updateNewEntryProp('releaseYear', value)
                            }
                        />
                    </div>
                    <div>
                        <label htmlFor={'duration'}>Duration</label>
                        <br />
                        <input
                            id={'duration'}
                            type={'number'}
                            min={1}
                            value={newEntry.duration}
                            onChange={({ target: { value } }) =>
                                updateNewEntryProp('duration', value)
                            }
                        />
                    </div>
                    <div>
                        <label htmlFor={'seasons'}>Seasons</label>
                        <br />
                        <input
                            id={'seasons'}
                            type={'number'}
                            min={0}
                            value={newEntry.seasons}
                            onChange={({ target: { value } }) => {
                                const newValue =
                                    parseInt(value) !== 0 ? value : null;
                                updateNewEntryProp('seasons', newValue);
                            }}
                        />
                    </div>
                    <div>
                        <label htmlFor={'episodes'}>Episodes</label>
                        <br />
                        <input
                            id={'episodes'}
                            type={'number'}
                            min={0}
                            value={newEntry.episodes}
                            onChange={({ target: { value } }) => {
                                const newValue =
                                    parseInt(value) !== 0 ? value : null;
                                updateNewEntryProp('episodes', newValue);
                            }}
                        />
                    </div>
                    <div>
                        <label htmlFor={'summary'}>Summary</label>
                        <br />
                        <textarea
                            id={'summary'}
                            rows={5}
                            cols={100}
                            value={newEntry.summary}
                            onChange={({ target: { value } }) =>
                                updateNewEntryProp('summary', value)
                            }
                        />
                    </div>
                    <div>
                        <div>
                            <label htmlFor={'genres'}>Genres</label>
                            <br />
                            <select
                                id={'genres'}
                                onChange={({ target: { value } }) =>
                                    addListItemFromState('genres', value)
                                }
                            >
                                {genreList.map((genre, i) => (
                                    <option value={i}>{genre.name}</option>
                                ))}
                            </select>
                        </div>
                        <div>
                            <ul>
                                {newEntry.genres.map(index => (
                                    <li>
                                        <span>{genreList[index].name}</span>

                                        <button
                                            onClick={event => {
                                                event.preventDefault();
                                                removeListItemFromState(
                                                    'genres',
                                                    index
                                                );
                                            }}
                                        >
                                            Remove
                                        </button>
                                    </li>
                                ))}
                            </ul>
                        </div>
                    </div>
                    <div>
                        <div id={'newContributor'}>
                            <label htmlFor={'contributors'}>Contributors</label>
                            <br />

                            <div style={{ margin: '20px' }}>
                                <label htmlFor={'newContributor'}>
                                    <b>New Contributor</b>
                                </label>
                                <div>
                                    <label htmlFor={'contributorName'}>
                                        Name
                                    </label>
                                    <br />
                                    <input
                                        id={'contributorName'}
                                        type={'text'}
                                        value={newContributor.name}
                                        onChange={({ target: { value } }) =>
                                            updateNewContributorProp(
                                                'name',
                                                value
                                            )
                                        }
                                    />
                                </div>
                                <div>
                                    <label htmlFor={'contributorType'}>
                                        Type
                                    </label>
                                    <br />
                                    <input
                                        id={'contributorType'}
                                        type={'text'}
                                        value={newContributor.type}
                                        onChange={({ target: { value } }) =>
                                            updateNewContributorProp(
                                                'type',
                                                value
                                            )
                                        }
                                    />
                                </div>
                                <button
                                    onClick={event => {
                                        event.preventDefault();
                                        let newContributors =
                                            newEntry.newContributors;
                                        newContributors.push(newContributor);
                                        setNewContributor({
                                            name: '',
                                            type: '',
                                        });
                                    }}
                                >
                                    Add
                                </button>
                            </div>
                            <select
                                id={'contributors'}
                                onChange={({ target: { value } }) =>
                                    addListItemFromState('contributors', {
                                        index: value,
                                        type: '',
                                    })
                                }
                            >
                                {contributorList.map((contributor, i) => (
                                    <option value={i}>
                                        {contributor.name}
                                    </option>
                                ))}
                            </select>
                        </div>
                        <div>
                            <label htmlFor={'selectedContributors'}>
                                Selected Contributors
                            </label>
                            <div>
                                <span>Name</span> | <span>Type</span>
                            </div>
                            <ul id={'selectedContributors'}>
                                {newEntry.contributors.map(contributor => (
                                    <li>
                                        <span>
                                            {
                                                contributorList[
                                                    contributor.index
                                                ].name
                                            }
                                        </span>
                                        <input
                                            value={contributor.type}
                                            type={'text'}
                                            onChange={({
                                                target: { value },
                                            }) => {
                                                let newContributors =
                                                    newEntry.contributors.map(
                                                        c => {
                                                            if (
                                                                c.index ===
                                                                contributor.index
                                                            ) {
                                                                c.type = value;
                                                            }
                                                            return c;
                                                        }
                                                    );
                                                setNewEntry({
                                                    ...newEntry,
                                                    contributors:
                                                        newContributors,
                                                });
                                            }}
                                        />
                                        <button
                                            onClick={event => {
                                                event.preventDefault();
                                                removeListItemFromState(
                                                    'contributors',
                                                    contributor
                                                );
                                            }}
                                        >
                                            Remove
                                        </button>
                                    </li>
                                ))}
                            </ul>
                        </div>
                        <div>
                            <label htmlFor={'newContributors'}>
                                New Contributors
                            </label>
                            <div>
                                <span>Name</span> | <span>Type</span>
                            </div>
                            <ul id={'newContributors'}>
                                {newEntry.newContributors.map((c, i) => (
                                    <li>
                                        <span>{c.name}</span>
                                        {', '}
                                        <span>{c.type}</span>
                                        <button
                                            onClick={event => {
                                                event.preventDefault();
                                                let newList =
                                                    newEntry.newContributors;
                                                newList = newList.filter(
                                                    (_, j) => i !== j
                                                );
                                                setNewEntry({
                                                    ...newEntry,
                                                    newContributors: newList,
                                                });
                                            }}
                                        >
                                            Remove
                                        </button>
                                    </li>
                                ))}
                            </ul>
                        </div>
                    </div>
                    <button onClick={submitEntry}>Submit</button>
                </form>
            </div>
        </div>
    );
}

export default CompanyPanel;
