import React, { useEffect, useState } from 'react';
import { BrowserRouter as Router, Switch, Route } from 'react-router-dom';

import { AuthKeyContextProvider } from './contextes/useAuthKey';

import Navbar from './components/Navbar';

import Home from './pages/Home';
import Login from './pages/Login';
import Register from './pages/Register';
import Entry from './pages/Entry';
import Profile from './pages/Profile';
import ApiMap from './utils/ApiMap';
import { AxiosInstance } from './utils/AxiosInstance';
import SearchResults from './pages/SearchResults';
import AdminPanel from './pages/AdminPanel';
import CompanyPanel from './pages/CompanyPanel/CompanyPanel';
import EditEntry from './pages/CompanyPanel/EditEntry';

function App() {
    const [authKey, setAuth] = useState(false);

    useEffect(() => {
        const route = ApiMap.getSession;
        AxiosInstance()
            .get(route, { withCredentials: true })
            .then(
                () => setAuth(true),
                () => setAuth(false)
            );
    });

    return (
        <AuthKeyContextProvider value={{ authKey, setAuth }}>
            <Router>
                <Navbar />
                <Switch>
                    <Route exact path="/" component={Home} />
                    <Route exact path="/login" component={Login} />
                    <Route exact path="/register" component={Register} />
                    <Route exact path="/entry/:id/:ep?" component={Entry} />
                    <Route exact path="/profile/:name?" component={Profile} />
                    <Route exact path="/search" component={SearchResults} />
                    <Route exact path="/admin" component={AdminPanel} />
                    <Route exact path="/company" component={CompanyPanel} />
                    <Route exact path="/company/edit" component={EditEntry} />
                </Switch>
            </Router>
        </AuthKeyContextProvider>
    );
}

export default App;
