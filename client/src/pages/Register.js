import React, { useState } from 'react';
import { useAuthKeyContext } from '../contextes/useAuthKey';
import { useHistory } from 'react-router-dom';

import { AxiosInstance } from '../utils/AxiosInstance';
import ApiMap from '../utils/ApiMap';

function Register() {
    const { authKey, setAuth } = useAuthKeyContext();

    if (authKey) {
        useHistory().push('/');
    }

    const [registerData, setRegisterData] = useState({
        username: '',
        password: '',
        confirmPassword: '',
        name: '',
    });

    const [errorMessage, setErrorMessage] = useState('');

    function updateData(key, value) {
        setRegisterData({
            ...registerData,
            ...{
                [key]: value,
            },
        });
    }

    function submitUser(event) {
        event.preventDefault();

        const data = registerData;
        updateData('confirmPassword', '');

        if (registerData.password !== registerData.confirmPassword) {
            setErrorMessage('Passwords do not match.');
            return;
        }

        const url = ApiMap['postUser'];

        AxiosInstance()
            .post(url, data, { withCredentials: true })
            .then(
                () => {
                    setAuth(true);
                    setErrorMessage('');
                },
                error => {
                    switch (error.response.status) {
                        case 403:
                        case 422:
                            setErrorMessage('Invalid data.');
                            break;
                        default:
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
                    value={registerData.username}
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
                    value={registerData.password}
                    onChange={({ target: { value } }) =>
                        updateData('password', value)
                    }
                />
            </div>
            <div>
                <label htmlFor={'confirmPassword'}>Confirm Password</label>
                <input
                    id={'confirmPassword'}
                    type={'password'}
                    value={registerData.confirmPassword}
                    onChange={({ target: { value } }) =>
                        updateData('confirmPassword', value)
                    }
                />
            </div>
            <div>
                <label htmlFor={'name'}>Name</label>
                <input
                    id={'name'}
                    type={'text'}
                    value={registerData.name}
                    onChange={({ target: { value } }) =>
                        updateData('name', value)
                    }
                />
            </div>
            <button onClick={submitUser}>Register</button>
        </form>
    );
}

export default Register;
