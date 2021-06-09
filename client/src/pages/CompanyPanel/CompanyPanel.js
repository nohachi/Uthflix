import React, { useEffect, useState } from 'react';
import AxiosInstance from '../../utils/AxiosInstance';
import ApiMap from '../../utils/ApiMap';
import EntryForm from './EntryForm';

function CompanyPanel() {
    function submitEntry(
        event,
        newEntry,
        contributorList,
        resetNewEntry,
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

    function patchEntry() {}

    return (
        <>
            <EntryForm submitFunc={submitEntry} />
        </>
    );
}

export default CompanyPanel;
