import React, { useEffect, useState } from 'react';
import AxiosInstance from '../../utils/AxiosInstance';
import ApiMap from '../../utils/ApiMap';
import EntryForm from './EntryForm';
import EntryList from './EntryList';
import { useHistory } from 'react-router-dom';

function CompanyPanel() {
    const history = useHistory();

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

    function submitEntry(event, contributorList, error, setError) {
        event.preventDefault();

        let data = Object.assign({}, newEntry);

        data.new_contributors = data.newContributors;
        delete data.newContributors;

        data.categories = data.genres;
        delete data.genres;
        console.log(data.contributors);
        console.log(contributorList);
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

    return (
        <div>
            <button onClick={() => history.push('/company/edit')}>
                Entry List
            </button>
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
