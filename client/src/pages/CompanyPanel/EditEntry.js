import React, { useState } from 'react';
import EntryList from './EntryList';
import EntryForm from './EntryForm';
import ApiMap from '../../utils/ApiMap';
import AxiosInstance from '../../utils/AxiosInstance';

function EditEntry() {
    const [entryInTheForm, setEntryInTheForm] = useState({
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

    const [successMessage, setSuccessMessage] = useState('');
    const [error, setError] = useState({
        patch: '',
        delete: '',
    });

    function patchEntry(event, newEntry, contributorList, genreList, error) {
        event.preventDefault();

        let data = Object.assign({}, newEntry);

        data.new_contributors = data.newContributors
            ? data.newContributors
            : [];
        delete data.newContributors;

        data.categories = data.genres;
        delete data.genres;

        data.contributors = data.contributors.map(contributor => {
            return {
                id: contributorList[contributor.index].id,
                type: contributor.type,
            };
        });

        const entryId = data.id;
        delete data.id;

        data.episodes =
            data.episodes && data.episodes.length > 0
                ? parseInt(data.episodes)
                : null;
        data.seasons =
            data.seasons && data.seasons.length > 0
                ? parseInt(data.seasons)
                : null;

        data.categories = data.categories.map(
            category => genreList[category].id
        );

        console.log(data);

        const route = ApiMap.companyPatchEntry;
        AxiosInstance()
            .patch(route, data, {
                params: { id: entryId },
                withCredentials: true,
            })
            .then(
                () => {
                    setError({ ...error, patch: '' });
                    setSuccessMessage('Entry updated successfully!');
                },
                () => {
                    setError({ ...error, patch: 'Could not update entry.' });
                    setSuccessMessage('');
                }
            );
    }

    return (
        <div>
            <span style={{ color: 'green' }}>{successMessage}</span>
            <div>
                {Object.values(error).map(e => (
                    <span style={{ color: 'red' }}>{e}</span>
                ))}
            </div>
            <div>
                <h3>Entries</h3>
                <EntryList setEntryInTheForm={setEntryInTheForm} />
            </div>
            <div>
                <EntryForm
                    title={'Edit Form'}
                    entryData={entryInTheForm}
                    submitFunc={patchEntry}
                />
            </div>
        </div>
    );
}

export default EditEntry;
