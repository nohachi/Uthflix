import React from 'react';
import { BrowserRouter as Router, Switch, Route, Link } from 'react-router-dom';

class Page {
    constructor(name, path) {
        this.name = name;
        this.path = path;
    }
}

function Navbar() {
    const pages = [
        new Page('Home', '/home'),
        new Page('Login', '/login'),
        new Page('Register', '/register'),
    ];

    return (
        <div>
            <ul>
                {pages.map(page => (
                    <li>
                        <Link to={page.path}>{page.name}</Link>
                    </li>
                ))}
            </ul>
        </div>
    );
}

export default Navbar;
