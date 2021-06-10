import React, { useEffect, useState } from 'react';
import AxiosInstance from '../../utils/AxiosInstance';
import ApiMap from '../../utils/ApiMap';
import EntryForm from './EntryForm';
import EntryList from './EntryList';
import { useHistory } from 'react-router-dom';

function CompanyPanel() {
    const history = useHistory();

    const [successMessage, setSuccessMessage] = useState('');
    const [newEntry, setNewEntry] = useState({
        name: '',
        release_year: '',
        duration: '',
        seasons: '',
        episodes: '',
        description: '',
        genres: [],
        contributors: [],
        newContributors: [],
    });

    function resetNewEntry() {
        setNewEntry({
            name: '',
            release_year: '',
            duration: '',
            seasons: '',
            episodes: '',
            description: '',
            genres: [],
            contributors: [],
            newContributors: [],
        });
    }

    function submitEntry(
        event,
        newEntry,
        contributorList,
        genreList,
        error,
        setError
    ) {
        event.preventDefault();

        let data = Object.assign({}, newEntry);

        data.new_contributors = data.newContributors;
        delete data.newContributors;

        data.categories = data.genres;
        delete data.genres;

        data.contributors = data.contributors.map(contributor => {
            return {
                id: contributorList[contributor.index].id,
                type: contributor.type,
            };
        });

        data.categories = data.categories.map(
            category => genreList[category].id
        );

        data.episodes =
            data.episodes.length > 0 ? parseInt(data.episodes) : null;
        data.seasons = data.seasons.length > 0 ? parseInt(data.seasons) : null;

        console.log(data);

        const route = ApiMap.companyPostEntry;
        AxiosInstance()
            .post(route, data, { withCredentials: true })
            .then(
                () => {
                    resetNewEntry();
                    setError({ ...error, newEntry: '' });
                    setSuccessMessage('Entry added successfully!');
                },
                () => {
                    setError({
                        ...error,
                        newEntry: 'Could not add new entry.',
                    });
                    setSuccessMessage('');
                }
            );
    }

    return (
        <div>
            <button onClick={() => history.push('/company/edit')}>
                Entry List
            </button>
            <br />
            <span style={{ color: 'green' }}>{successMessage}</span>
            <br />
            <EntryForm
                title={'New Entry'}
                entryData={newEntry}
                setEntryData={setNewEntry}
                submitFunc={submitEntry}
            />
        </div>
    );
}

export default CompanyPanel;
