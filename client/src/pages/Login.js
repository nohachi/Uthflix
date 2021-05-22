import React, { useState } from 'react';
import { useAuthKeyContext } from '../contextes/useAuthKey';
import { useHistory } from 'react-router-dom';

import { AxiosInstance } from '../utils/AxiosInstance';
import ApiMap from '../utils/ApiMap';

function Login() {
    const { authKey, setAuth } = useAuthKeyContext();

    if (authKey) {
        useHistory().push('/');
    }

    const [loginData, setLoginData] = useState({
        username: '',
        password: '',
    });

    const [errorMessage, setErrorMessage] = useState('');

    function updateData(key, value) {
        setLoginData({
            ...loginData,
            ...{
                [key]: value,
            },
        });
    }

    function submitSession(event) {
        event.preventDefault();

        const data = loginData;
        updateData('password', '');

        const url = ApiMap['postSession'];

        AxiosInstance()
            .post(url, data, { withCredentials: true })
            .then(
                response => {
                    setAuth(true);
                    setErrorMessage('');
                },
                error => {
                    if (error.response.status === 401) {
                        setErrorMessage('Invalid username or password.');
                    } else {
                        setErrorMessage('Network error.');
                    }
                }
            );
    }

    return (
        <form>
            <span style={{ color: 'red' }}>{errorMessage}</span>
            <div>
                <label htmlFor={'username'}>Username</label>
                <input
                    id={'username'}
                    type={'text'}
                    value={loginData.username}
                    onChange={({ target: { value } }) =>
                        updateData('username', value)
                    }
                />
            </div>
            <div>
                <label htmlFor={'password'}>Password</label>
                <input
                    id={'password'}
                    type={'password'}
                    value={loginData.password}
                    onChange={({ target: { value } }) =>
                        updateData('password', value)
                    }
                />
            </div>
            <button onClick={submitSession}>Login</button>
        </form>
    );
}

export default Login;
