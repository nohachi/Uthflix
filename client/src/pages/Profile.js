import React, { useEffect, useState } from 'react';
import { useHistory, useParams } from 'react-router-dom';
import { AxiosInstance } from '../utils/AxiosInstance';

import ApiMap from '../utils/ApiMap';
import { useAuthKeyContext } from '../contextes/useAuthKey';

function Home() {
    const authKey = useAuthKeyContext().authKey;

    const [user, setUser] = useState({
        username: '',
        name: '',
        role: '',
    });

    const [comments, setComments] = useState([]);
    const [favouriteMovies, setFavouriteMovies] = useState([]);
    const [favouriteSeries, setFavouriteSeries] = useState([]);

    const { name } = useParams();

    if (!authKey && !name) {
        useHistory().push('/');
    }

    const [errorMessages, setErrorMessages] = useState({
        user: '',
        comments: '',
        favourites: '',
    });

    function setErrorMessage(type, message) {
        setErrorMessages({
            ...errorMessages,
            ...{
                [type]: message,
            },
        });
    }

    useEffect(() => {
        if (authKey && !name) {
            let route = ApiMap.getSelf;
            AxiosInstance()
                .get(route, { withCredentials: true })
                .then(
                    response => {
                        setErrorMessage('user', '');
                        setUser(response.data);
                    },
                    () => setErrorMessage('user', 'Could not fetch user.')
                );
        } else {
            let route = ApiMap.getUser;
            AxiosInstance()
                .get(route, { params: { username: name } })
                .then(
                    response => {
                        setErrorMessage('user', '');
                        setUser(response.data);
                    },
                    () => setErrorMessage('user', 'Could not fetch user.')
                );
        }
    }, []);

    let role;
    switch (parseInt(user.role)) {
        case 0:
            role = 'User';
            break;
        case 1:
            role = 'Company';
            break;
        case 2:
            role = 'Admin';
            break;
        default:
            role = '';
    }

    function getFavourites(type) {
        let route = ApiMap.getFavourites;

        if (authKey && !name) {
            AxiosInstance()
                .get(route, { params: { type }, withCredentials: true })
                .then(
                    response => {
                        setErrorMessage('favourites', '');
                        if (type === 'series') {
                            setFavouriteSeries(response.data);
                        } else {
                            setFavouriteMovies(response.data);
                        }
                    },
                    () => {
                        setErrorMessage(
                            'favourites',
                            'Could not fetch favourites.'
                        );
                        if (type === 'series') {
                            setFavouriteSeries([]);
                        } else {
                            setFavouriteMovies([]);
                        }
                    }
                );
        } else {
            AxiosInstance()
                .get(route, { params: { type, user: name } })
                .then(
                    ({ data }) => {
                        setErrorMessage('favourites', '');
                        if (type === 'series') {
                            setFavouriteSeries(data);
                        } else {
                            setFavouriteMovies(data);
                        }
                    },
                    () => {
                        setErrorMessage(
                            'favourites',
                            'Could not remove from favourites.'
                        );
                        if (type === 'series') {
                            setFavouriteSeries([]);
                        } else {
                            setFavouriteMovies([]);
                        }
                    }
                );
        }
    }

    function deleteFavourite(id) {
        if (authKey && !name) {
            let route = ApiMap.deleteFavourite;
            AxiosInstance()
                .delete(route, { params: { entry: id }, withCredentials: true })
                .then(
                    () => {
                        setErrorMessage('favourites', '');
                        getFavourites('series');
                        getFavourites('movies');
                    },
                    () => {
                        setErrorMessage(
                            'favourites',
                            'Could not delete from favourites.'
                        );
                    }
                );
        }
    }

    function getComments() {
        if (authKey && !name) {
            let route = ApiMap.getSelfComments;
            AxiosInstance()
                .get(route, { withCredentials: true })
                .then(
                    response => {
                        let comments = response.data;

                        comments.forEach(comment => (comment.edit = false));

                        setErrorMessage('comments', '');
                        setComments(comments);
                    },
                    () => {
                        setErrorMessage(
                            'comments',
                            'Could not fetch comments.'
                        );
                        setComments([]);
                    }
                );
        } else {
            let route = ApiMap.getCommentsByUser;
            AxiosInstance()
                .get(route, { params: { username: name } })
                .then(
                    response => {
                        let comments = response.data;

                        comments.forEach(comment => (comment.edit = false));

                        setErrorMessage('comments', '');
                        setComments(comments);
                    },
                    () => {
                        setErrorMessage(
                            'comments',
                            'Could not fetch comments.'
                        );
                        setComments([]);
                    }
                );
        }
    }

    useEffect(() => getComments(), []);
    useEffect(() => getFavourites('series'), []);
    useEffect(() => getFavourites('movies'), []);

    function updateComment(prop, index, value) {
        let newComments = [...comments];
        newComments[index] = {
            ...newComments[index],
            [prop]: value,
        };
        setComments(newComments);
    }

    function commentPatchRequest(index) {
        const route = ApiMap.patchComment;
        AxiosInstance()
            .patch(route, comments[index], {
                params: { comment: comments[index].id },
                withCredentials: true,
            })
            .then(
                () => getComments(),
                () => getComments()
            );
    }

    function commentDeleteRequest(index) {
        const route = ApiMap.deleteComment;
        AxiosInstance()
            .delete(route, {
                params: { comment: comments[index].id },
                withCredentials: true,
            })
            .then(
                () => getComments(),
                () => getComments()
            );
    }

    return (
        <div>
            <div>
                {Object.values(errorMessages).map(
                    (errorMessage, i) =>
                        errorMessage && (
                            <>
                                <span key={i} style={{ color: 'red' }}>
                                    {errorMessage}
                                </span>
                                <br />
                            </>
                        )
                )}
            </div>
            <div>
                {user.username && <h1>Username: {user.username}</h1>}
                {user.name && <h2>Name: {user.name}</h2>}
                {user.role && <h2>Role: {role}</h2>}
            </div>
            <div>
                <h1>Favourites</h1>
                <div>
                    <h3>Series</h3>
                    {favouriteSeries.map((favourite, i) => (
                        <div>
                            <a href={`/entry/${favourite.id}`}>
                                {favourite.name}
                            </a>
                            {!name && (
                                <button
                                    onClick={() =>
                                        deleteFavourite(favourite.id)
                                    }
                                >
                                    Remove
                                </button>
                            )}
                        </div>
                    ))}
                </div>
                <div>
                    <h3>Movies</h3>
                    {favouriteMovies.map(favourite => (
                        <div>
                            <a href={`/entry/${favourite.id}`}>
                                {favourite.name}
                            </a>
                            {!name && (
                                <button
                                    onClick={() =>
                                        deleteFavourite(favourite.id)
                                    }
                                >
                                    Remove
                                </button>
                            )}
                        </div>
                    ))}
                </div>
            </div>
            <div>
                <h1>Comments</h1>
                {comments.map((comment, i) => (
                    <div>
                        <a
                            href={`/entry/${comment.entry.id}`}
                            style={{ fontWeight: 'bold' }}
                        >
                            {comment.entry.name}
                        </a>
                        <br />
                        <span>Episode: {comment.episode}</span>
                        <br />

                        {!comment.edit ? (
                            <div>
                                <span>Rating: {comment.rating}</span>
                                <br />
                                {comment.comment.split('\n').map(c => (
                                    <p>{c}</p>
                                ))}
                                {comment.you && (
                                    <>
                                        <button
                                            onClick={() =>
                                                updateComment('edit', i, true)
                                            }
                                        >
                                            Edit
                                        </button>
                                        <button
                                            onClick={() =>
                                                commentDeleteRequest(i)
                                            }
                                        >
                                            Delete
                                        </button>
                                    </>
                                )}
                            </div>
                        ) : (
                            <div>
                                <input
                                    id={'rating'}
                                    type={'number'}
                                    step={'0.1'}
                                    min={0}
                                    max={10}
                                    value={comment.rating}
                                    onChange={({ target: { value } }) =>
                                        updateComment('rating', i, value)
                                    }
                                />
                                <br />
                                <textarea
                                    onChange={({ target: { value } }) =>
                                        updateComment('comment', i, value)
                                    }
                                    rows={10}
                                    cols={100}
                                >
                                    {comment.comment}
                                </textarea>
                                <br />
                                <button onClick={() => commentPatchRequest(i)}>
                                    Submit
                                </button>
                                <button onClick={() => getComments()}>
                                    Cancel
                                </button>
                                <button onClick={() => commentDeleteRequest(i)}>
                                    Delete
                                </button>
                                <br />
                            </div>
                        )}
                    </div>
                ))}
            </div>
        </div>
    );
}

export default Home;
