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
    switch (parseInt(role)) {
        case 1:
            pages.push(new Page('Company Panel', '/company'));
            break;
        case 2:
            pages.push(new Page('Admin Panel', '/admin'));
            break;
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
                getRole();
            });
    }

    function getRole() {
        if (authKey) {
            const route = ApiMap.getUser;
            AxiosInstance()
                .get(route, { withCredentials: true })
                .then(
                    ({ data }) => setRole(data.role),
                    () => setRole(0)
                );
            setTimeout(getRole, 10000);
        }
    }

    function getTimeDifference(epoch) {
        const now = Math.floor(new Date().getTime() / 1000);

        const difference = epoch - now;
        let strMessage = '';

        if (Math.abs(difference / 60) < 1) {
            return difference > 0 ? 'starts soon!' : 'has just started!';
        } else if (Math.abs(difference / 60 / 60) < 1) {
            const diff = Math.abs(Math.round(difference / 60));
            strMessage = `${diff} minute${diff === 1 ? '' : 's'}`;
        } else if (Math.abs(difference / 60 / 60 / 24) < 1) {
            const diff = Math.abs(Math.round(difference / 60 / 60));
            strMessage = `${diff} hour${diff === 1 ? '' : 's'}`;
        } else if (Math.abs(difference / 60 / 60 / 24 / 30) < 1) {
            const diff = Math.abs(Math.round(difference / 60 / 60 / 60 / 30));
            strMessage = `${diff} month${diff === 1 ? '' : 's'}`;
        } else {
            const diff = Math.abs(
                Math.round(difference / 60 / 60 / 60 / 30 / 12)
            );
            strMessage = `${diff} year${diff === 1 ? '' : 's'}`;
        }

        if (difference > 0) {
            strMessage = `starts in ${strMessage}.`;
        } else {
            strMessage = `started ${strMessage} ago.`;
        }
        return strMessage;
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
                            `(${notificationsList.length})`}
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
                                            {getTimeDifference(
                                                notification.watch_date
                                            )}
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
