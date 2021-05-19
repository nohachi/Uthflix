import React, { useState } from 'react';
import { BrowserRouter as Router, Switch, Route } from 'react-router-dom';
import { useCookies } from 'react-cookie';

import { AuthKeyContextProvider } from './contextes/useAuthKey';

import Navbar from './Navbar';

import Home from './pages/Home';
import Login from './pages/Login';
import Register from './pages/Register';
import Entry from './pages/Entry';

function App() {
    const [cookie, setCookie, removeCookie] = useCookies(['authKey']);
    const [authKey, setAuth] = useState(
        Object.keys(cookie).length > 0 ? cookie : null
    );

    function setAuthKey(authKey) {
        setAuth(authKey);
        if (authKey) {
            setCookie('authKey', authKey, { path: '/' });
        } else {
            removeCookie('authKey');
        }
    }

    return (
        <AuthKeyContextProvider value={{ authKey, setAuthKey }}>
            <Router>
                <Navbar />
                <Switch>
                    <Route exact path="/" component={Home} />
                    <Route exact path="/login" component={Login} />
                    <Route exact path="/register" component={Register} />
                    <Route exact path="/entry/:id" component={Entry} />
                </Switch>
            </Router>
        </AuthKeyContextProvider>
    );
}

export default App;
