import React, { useEffect, useState } from 'react';
import { useHistory } from 'react-router-dom';
import ApiMap from '../utils/ApiMap';
import { AxiosInstance } from '../utils/AxiosInstance';
import { useAuthKeyContext } from '../contextes/useAuthKey';

function AdminPanel() {
    const authKey = useAuthKeyContext().authKey;
    const history = useHistory();

    const [error, setError] = useState('');

    const [users, setUsers] = useState([]);
    const [companies, setCompanies] = useState([]);
    const [adminPassword, setAdminPassword] = useState('');

    function getRole() {
        const route = ApiMap.getUser;
        AxiosInstance()
            .get(route, { withCredentials: true })
            .then(
                ({ data }) => {
                    let role = data.role;
                    if (parseInt(role) !== 2) {
                        history.push('/');
                    }
                },
                () => history.push('/')
            );
        setTimeout(getRole, 10000);
    }

    function patchUser(index, users, callback) {
        const user = users[index];

        const route = `${ApiMap.adminPatchUser}?id=${user.id}`;

        let data = {
            username: user.username,
            name: user.name,
            role: user.role,
            banned: user.banned,
        };

        if (user.password.length > 0) {
            data.password = user.password;
        }

        const body = {
            data,
            adminPassword,
        };

        AxiosInstance()
            .patch(route, body, { withCredentials: true })
            .then(
                () => {
                    getUsersByRole(0, users, setUsers, callback, user.id);
                    getUsersByRole(
                        1,
                        companies,
                        setCompanies,
                        callback,
                        user.id
                    );
                    setError('');
                },
                ({ response }) => {
                    getUsersByRole(0, users, setUsers, callback, user.id);
                    getUsersByRole(
                        1,
                        companies,
                        setCompanies,
                        callback,
                        user.id
                    );
                    switch (response.status) {
                        case 404:
                            setError('Invalid password or session expired.');
                            break;
                        case 500:
                            setError('Server error.');
                            break;
                        default:
                            setError('An error had occurrssssssssssed.');
                    }
                }
            );
    }

    function getUsersByRole(
        role,
        state,
        setState,
        callback = () => {},
        lastUpdatedId = -1
    ) {
        const route = `${ApiMap.adminGetUserByRole}?role=${role}`;
        AxiosInstance()
            .get(route, { withCredentials: true })
            .then(
                response => {
                    let data = response.data;

                    let userUpdated = users
                        .concat(companies)
                        .find(user => user.id === lastUpdatedId);

                    data = data.map(user => {
                        const oldUserState = users
                            .concat(companies)
                            .find(s => s.id === user.id);

                        if (oldUserState && oldUserState.edit) {
                            user = oldUserState;

                            if (userUpdated && user.id === userUpdated.id) {
                                user.edit = false;
                                user.password = '';
                            }
                        } else {
                            user.edit = false;
                            user.password = '';
                            user.role = role;
                        }

                        return user;
                    });
                    setState(data);
                    callback();
                },
                () => {
                    setState([]);
                    callback();
                }
            );
    }

    function deleteUser(id) {
        const route = `${ApiMap.adminDeleteUser}?id=${id}`;
        AxiosInstance()
            .delete(route, {
                data: { adminPassword },
                withCredentials: true,
            })
            .then(
                () => {
                    getUsersByRole(0, users, setUsers);
                    getUsersByRole(1, companies, setCompanies);
                    setError('');
                },
                ({ response }) => {
                    switch (response.status) {
                        case 404:
                            setError(
                                'Invalid admin password or session expired.'
                            );
                            break;
                        case 500:
                            setError('Server error.');
                            break;
                        default:
                            setError('Error');
                    }
                }
            );
    }

    function updateUser(prop, index, value, state, setState) {
        let newState = [...state];
        newState[index] = {
            ...newState[index],
            [prop]: value,
        };
        setState(newState);
    }

    function updateUserTwoProps(
        prop1,
        prop2,
        index,
        value1,
        value2,
        state,
        setState
    ) {
        let newState = [...state];
        newState[index] = {
            ...newState[index],
            [prop1]: value1,
            [prop2]: value2,
        };
        setState(newState);
    }

    function userList(title, userList, setUserList, role = 0) {
        return (
            <div>
                <h2>{title}</h2>
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Banned</th>
                    </tr>
                    {userList.map((user, i) => (
                        <tr>
                            <td>{user.id}</td>
                            <td>
                                {user.edit ? (
                                    <input
                                        type={'text'}
                                        value={user.username}
                                        onChange={({ target: { value } }) =>
                                            updateUser(
                                                'username',
                                                i,
                                                value,
                                                userList,
                                                setUserList
                                            )
                                        }
                                    />
                                ) : (
                                    <span>{user.username}</span>
                                )}
                            </td>
                            <td>
                                {user.edit ? (
                                    <input
                                        type={'text'}
                                        value={user.name}
                                        onChange={({ target: { value } }) =>
                                            updateUser(
                                                'name',
                                                i,
                                                value,
                                                userList,
                                                setUserList
                                            )
                                        }
                                    />
                                ) : (
                                    <span>{user.name}</span>
                                )}
                            </td>
                            <td>
                                {user.edit ? (
                                    <select
                                        onChange={({ target: { value } }) =>
                                            updateUser(
                                                'role',
                                                i,
                                                value,
                                                userList,
                                                setUserList
                                            )
                                        }
                                        defaultValue={user.role}
                                    >
                                        <option value={0}>User</option>
                                        <option value={1}>Company</option>
                                    </select>
                                ) : (
                                    <span>
                                        {parseInt(user.role) === 0
                                            ? 'User'
                                            : 'Company'}
                                    </span>
                                )}
                            </td>
                            <td>
                                {user.edit ? (
                                    <select
                                        onChange={({ target: { value } }) =>
                                            updateUser(
                                                'banned',
                                                i,
                                                value,
                                                userList,
                                                setUserList
                                            )
                                        }
                                        defaultValue={user.banned}
                                    >
                                        <option value={0}>Not Banned</option>
                                        <option value={1}>Banned</option>
                                    </select>
                                ) : (
                                    <span>
                                        {parseInt(user.banned) === 1
                                            ? 'Banned'
                                            : 'Not banned'}
                                    </span>
                                )}
                            </td>
                            <td>
                                <input
                                    onChange={({ target: { value } }) =>
                                        updateUser(
                                            'password',
                                            i,
                                            value,
                                            userList,
                                            setUserList
                                        )
                                    }
                                    value={user.password}
                                    readOnly={!user.edit}
                                    type={'password'}
                                    placeholder={'Set new password'}
                                />
                            </td>
                            <td>
                                {user.edit ? (
                                    <>
                                        <button
                                            onClick={() => {
                                                patchUser(i, userList);
                                            }}
                                        >
                                            Submit
                                        </button>
                                        <button
                                            onClick={() => {
                                                getUsersByRole(
                                                    role,
                                                    userList,
                                                    setUserList,
                                                    () => {
                                                        updateUserTwoProps(
                                                            'password',
                                                            'edit',
                                                            i,
                                                            '',
                                                            false,
                                                            userList,
                                                            setUserList
                                                        );
                                                    }
                                                );
                                            }}
                                        >
                                            Cancel
                                        </button>
                                    </>
                                ) : (
                                    <button
                                        onClick={() =>
                                            updateUser(
                                                'edit',
                                                i,
                                                true,
                                                userList,
                                                setUserList
                                            )
                                        }
                                    >
                                        Edit
                                    </button>
                                )}
                                <button onClick={() => deleteUser(user.id)}>
                                    Delete
                                </button>
                            </td>
                        </tr>
                    ))}
                </table>
            </div>
        );
    }

    if (!authKey) {
        history.push('/');
    }

    useEffect(getRole, []);
    useEffect(() => getUsersByRole(0, users, setUsers), []);
    useEffect(() => getUsersByRole(1, companies, setCompanies), []);

    return (
        <div>
            <h1>Admin Panel</h1>
            <span style={{ color: 'red' }}>{error}</span>
            <br />
            <label for={'adminPassword'}>Your Password</label>
            <br />
            <input
                id={'adminPassword'}
                type={'password'}
                placeholder={'Your password'}
                value={adminPassword}
                onChange={({ target: { value } }) => setAdminPassword(value)}
            />
            {userList('Registered Users', users, setUsers)}
            {userList('Registered Companies', companies, setCompanies)}
        </div>
    );
}

export default AdminPanel;
