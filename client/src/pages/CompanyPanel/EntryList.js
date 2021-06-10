import React, { useEffect, useState } from 'react';
import AxiosInstance from '../../utils/AxiosInstance';
import ApiMap from '../../utils/ApiMap';
import { useHistory } from 'react-router-dom';

function EntryList({ setEntryInTheForm }) {
    const [entryList, setEntryList] = useState([]);

    function getEntries() {
        const route = ApiMap.companyGetEntry;
        AxiosInstance()
            .get(route, { withCredentials: true })
            .then(response => setEntryList(response.data));
    }

    function deleteEntry(id) {
        const route = ApiMap.companyDeleteEntry;
        AxiosInstance()
            .delete(route, { params: { id }, withCredentials: true })
            .then(getEntries);
    }

    useEffect(getEntries, []);

    return (
        <ul>
            {entryList.map(entry => (
                <li>
                    <span>
                        <a href={`/entry/${entry.id}`}>{entry.name}</a>
                        <button
                            onClick={() => {
                                let entryData = Object.assign({}, entry);
                                entryData.genres = entryData.categories;
                                delete entryData.categories;

                                setEntryInTheForm(entryData);
                            }}
                        >
                            Edit
                        </button>
                        <button onClick={() => deleteEntry(entry.id)}>
                            Delete
                        </button>
                    </span>
                </li>
            ))}
        </ul>
    );
}

export default EntryList;
