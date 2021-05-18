import React, { useState } from 'react';
import { BrowserRouter as Router, Switch, Route } from 'react-router-dom';
import Navbar from './Navbar';
import { useCookies } from 'react-cookie';

import { AuthKeyContextProvider } from './contextes/useAuthKey';

import Home from './pages/Home';
import Login from './pages/Login';
import Register from './pages/Register';

function App() {
    const [cookie, setCookie, removeCookie] = useCookies(['authKey']);
    console.log(cookie);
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
                    {!authKey && (
                        <>
                            <Route exact path="/login" component={Login} />
                            <Route
                                exact
                                path="/register"
                                component={Register}
                            />
                        </>
                    )}
                </Switch>
            </Router>
        </AuthKeyContextProvider>
    );
}

export default App;
