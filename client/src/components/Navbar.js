import React from 'react';
import {
    BrowserRouter as Router,
    Switch,
    Route,
    Link,
    useHistory,
} from 'react-router-dom';

import { useAuthKeyContext } from '../contextes/useAuthKey';
import ApiMap from '../utils/ApiMap';
import { AxiosInstance } from '../utils/AxiosInstance';

class Page {
    constructor(name, path) {
        this.name = name;
        this.path = path;
    }
}

function Navbar() {
    const { authKey, setAuth } = useAuthKeyContext();

    const pages = [new Page('Home', '/')];

    if (!authKey) {
        pages.push(new Page('Login', '/login'));
        pages.push(new Page('Register', '/register'));
    } else {
        pages.push(new Page('Profile', '/profile'));
    }

    function deleteSession() {
        const url = ApiMap.deleteSession;

        AxiosInstance()
            .delete(url, { withCredentials: true })
            .then(() => {
                setAuth(false);
            });
    }

    return (
        <ul style={{ display: 'flex', listStyleType: 'none' }}>
            {pages.map((page, i) => (
                <>
                    <li key={i}>
                        <Link key={i} to={page.path}>
                            {page.name}
                        </Link>
                    </li>
                    {(i + 1 < pages.length || (i < pages.length && authKey)) &&
                        '|'}
                </>
            ))}
            {authKey && (
                <li>
                    <a href={'#'} onClick={deleteSession}>
                        Logout
                    </a>
                </li>
            )}
        </ul>
    );
}

export default Navbar;
