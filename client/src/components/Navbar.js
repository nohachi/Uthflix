import React, { useEffect, useState } from 'react';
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

    const [role, setRole] = useState(0);
    const [notificationsMenu, setNotificationsMenu] = useState(false);
    const [notificationsList, setNotificationsList] = useState([]);

    const pages = [new Page('Home', '/')];

    if (!authKey) {
        pages.push(new Page('Login', '/login'));
        pages.push(new Page('Register', '/register'));
    } else {
        pages.push(new Page('Profile', '/profile'));
    }
    if (parseInt(role) === 2) {
        pages.push(new Page('Admin Panel', '/admin'));
    }

    function getNotifications() {
        if (authKey) {
            const route = ApiMap.getUpcoming;
            AxiosInstance()
                .get(route, { withCredentials: true })
                .then(
                    response => setNotificationsList(response.data),
                    () => setNotificationsList([])
                );
            setTimeout(getNotifications, 10000);
        }
    }

    function markNotificationAsRead(id) {
        const route = `${ApiMap.patchNotifications}?id=${id}`;
        AxiosInstance()
            .delete(route, { withCredentials: true })
            .then(
                () => getNotifications(),
                () => getNotifications()
            );
    }

    function deleteSession() {
        const url = ApiMap.deleteSession;

        AxiosInstance()
            .delete(url, { withCredentials: true })
            .then(() => {
                setAuth(false);
            });
    }

    function getRole() {
        const route = ApiMap.getUser;
        AxiosInstance()
            .get(route, { withCredentials: true })
            .then(
                ({ data }) => setRole(data.role),
                () => setRole(0)
            );
        setTimeout(getRole, 10000);
    }

    useEffect(getNotifications, [authKey]);

    useEffect(() => {
        function closeNotificationCard({ target: { classList } }) {
            if (!classList.contains('notifications')) {
                setNotificationsMenu(false);
            }
        }

        document.addEventListener('click', closeNotificationCard);

        return () =>
            document.removeEventListener('click', closeNotificationCard);
    }, []);

    useEffect(getRole, [authKey]);

    return (
        <div style={{ display: 'flex' }}>
            <ul style={{ display: 'flex', listStyleType: 'none' }}>
                {pages.map((page, i) => (
                    <>
                        <li key={i}>
                            <Link key={i} to={page.path}>
                                {page.name}
                            </Link>
                        </li>
                        {(i + 1 < pages.length ||
                            (i < pages.length && authKey)) &&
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
            {authKey && (
                <div className={'notifications'} style={{ margin: 'auto' }}>
                    <span
                        className={'notifications'}
                        style={{ cursor: 'pointer', color: 'blue' }}
                        onClick={() => setNotificationsMenu(!notificationsMenu)}
                    >
                        Notifications{' '}
                        {notificationsList.length > 0 &&
                            notificationsList.length}
                    </span>
                    {notificationsMenu && (
                        <ul
                            className={'notifications'}
                            style={{
                                position: 'absolute',
                                listStyleType: 'none',
                                border: '1px solid black',
                                padding: '5px 20px',
                            }}
                        >
                            {notificationsList.length > 0 ? (
                                notificationsList.map(notification => (
                                    <li className={'notifications'}>
                                        <span className={'notifications'}>
                                            {notification.entry.name}{' '}
                                            {notification.watch_date -
                                                Math.round(
                                                    new Date().getTime() / 1000
                                                ) >
                                            0
                                                ? 'is about to start'
                                                : 'has started'}
                                        </span>
                                        <button
                                            className={'notifications'}
                                            onClick={() =>
                                                markNotificationAsRead(
                                                    notification.id
                                                )
                                            }
                                        >
                                            Mark as read
                                        </button>
                                    </li>
                                ))
                            ) : (
                                <li className={'notifications'}>
                                    No notifications
                                </li>
                            )}
                        </ul>
                    )}
                </div>
            )}
        </div>
    );
}

export default Navbar;
