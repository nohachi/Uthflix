import React from 'react';
import { BrowserRouter as Router, Switch, Route, Link } from 'react-router-dom';

import { useAuthKeyContext } from './contextes/useAuthKey';

class Page {
    constructor(name, path) {
        this.name = name;
        this.path = path;
    }
}

function Navbar() {
    const { authKey, setAuthKey } = useAuthKeyContext();

    const pages = [new Page('Home', '/')];

    if (!authKey) {
        pages.push(new Page('Login', '/login'));
        pages.push(new Page('Register', '/register'));
    }

    return (
        <ul>
            {pages.map((page, i) => (
                <li key={i}>
                    <Link key={i} to={page.path}>
                        {page.name}
                    </Link>
                </li>
            ))}
            {authKey && (
                <a href={'#'} onClick={() => setAuthKey(null)}>
                    Logout
                </a>
            )}
        </ul>
    );
}

export default Navbar;
