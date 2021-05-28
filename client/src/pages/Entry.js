import React, { useEffect, useState } from 'react';
import { useParams } from 'react-router-dom';
import AxiosInstanceAuth, { AxiosInstance } from '../utils/AxiosInstance';

import ApiMap from '../utils/ApiMap';
import { useAuthKeyContext } from '../contextes/useAuthKey';

function Home() {
    const authKey = useAuthKeyContext().authKey;
    const { id } = useParams();

    const [notifications, setNotifications] = useState([]);
    const [entry, setEntry] = useState({});
    const [comments, setComments] = useState([]);
    const [episode, setEpisode] = useState();
    const [comment, setComment] = useState({
        rating: null,
        comment: '',
    });

    const [dateInput, setDateInput] = useState({ date: '', time: '' });

    const [errorMessages, setErrorMessages] = useState({
        entry: '',
        comments: '',
        comment: '',
    });

    function setErrorMessage(type, message) {
        setErrorMessages({
            ...errorMessages,
            ...{
                [type]: message,
            },
        });
    }

    function getEntry() {
        let route = ApiMap.getEntryById;

        AxiosInstance()
            .get(route, {
                params: {
                    id,
                },
                withCredentials: true,
            })
            .then(response => {
                setErrorMessage('entry', '');
                let data = response.data;

                setEntry(data);

                route = ApiMap.getCommentsById;

                const episode = response.data.episodes ? 1 : null;
                fetchComments(episode);
            });
    }

    function fetchComments(episode) {
        const route = ApiMap.getCommentsById;
        let params;
        setEpisode(episode);

        if (episode) {
            params = {
                entry: id,
                episode: episode,
            };
        } else {
            params = { entry: id };
        }
        AxiosInstance()
            .get(route, { params, withCredentials: true })
            .then(
                response => {
                    setErrorMessage('comments', '');

                    let commentList = response.data;

                    commentList.forEach(c => (c.edit = false));

                    setComments(commentList);
                },
                () => () =>
                    setErrorMessage('comments', 'Could not fetch comments.')
            );
    }

    function postComment() {
        const route = ApiMap.postComment;
        const data = {
            ...comment,
            ...{ episode, entry_id: parseInt(id) },
        };

        if (comment.rating === '') {
            data.rating = null;
        }

        AxiosInstanceAuth()
            .post(route, data, { withCredentials: true })
            .then(
                () => {
                    setComment({ rating: '', comment: '' });
                    fetchComments(episode);
                    setErrorMessage('comment', '');
                },
                error => {
                    if (error.response.status === 409) {
                        setErrorMessage('comment', 'Episode already rated.');
                    } else {
                        setErrorMessage('comment', 'Could not post comment.');
                    }
                }
            );
    }

    function patchComment(index) {
        const route = ApiMap.patchComment;
        const data = { ...comments[index] };
        AxiosInstanceAuth()
            .patch(route, data, {
                params: { comment: data.id },
                withCredentials: true,
            })
            .then(
                () => {
                    setComment({ rating: '', comment: '' });
                    fetchComments(episode);
                    setErrorMessage('comment', '');
                },
                () => setErrorMessage('comment', 'Could not update comment.')
            );
    }

    function deleteComment(index) {
        const route = ApiMap.deleteComment;
        AxiosInstanceAuth()
            .delete(route, {
                params: { comment: comments[index].id },
                withCredentials: true,
            })
            .then(
                () => {
                    setComment({ rating: '', comment: '' });
                    fetchComments(episode);
                    setErrorMessage('comment', '');
                },
                () => setErrorMessage('comment', 'Could not delete comment.')
            );
    }

    function addFavourite() {
        const route = ApiMap.postFavourite;

        AxiosInstanceAuth()
            .post(
                route,
                {},
                {
                    params: { entry: entry.id },
                    withCredentials: true,
                }
            )
            .then(
                () => {
                    setErrorMessage('favourite', '');
                    getEntry();
                },
                () =>
                    setErrorMessage('favourite', 'Could not add to favourites.')
            );
    }

    function removeFavourite() {
        const route = ApiMap.deleteFavourite;
        AxiosInstanceAuth()
            .delete(route, {
                params: { entry: entry.id },
                withCredentials: true,
            })
            .then(
                () => {
                    setErrorMessage('favourite', '');
                    getEntry();
                },
                () =>
                    setErrorMessage(
                        'favourite',
                        'Could not remove from favourites.'
                    )
            );
    }

    function updateComment(prop, index, value) {
        let newComments = [...comments];
        newComments[index] = {
            ...newComments[index],
            [prop]: value,
        };
        setComments(newComments);
    }

    function getNotifications() {
        const route = `${ApiMap.getNotifications}?id=${id}`;
        AxiosInstance()
            .get(route, { withCredentials: true })
            .then(
                response => {
                    setNotifications(response.data);
                },
                () => setNotifications([])
            );
        setTimeout(getNotifications, 10000);
    }

    function deleteNotification(id) {
        const route = `${ApiMap.deleteNotification}?id=${id}`;
        AxiosInstance()
            .delete(route, { withCredentials: true })
            .then(
                () => getNotifications(),
                () => getNotifications()
            );
    }

    function addToWatch() {
        const dateString = `${dateInput.date}T${dateInput.time}:00.000000`;
        const epoch = dateToEpoch(dateString);
        const route = ApiMap.postNotification;
        AxiosInstance()
            .post(
                route,
                { entry_id: id, watch_date: epoch },
                { withCredentials: true }
            )
            .then(
                () => {
                    getNotifications();
                    setDateInput({ date: '', time: '' });
                },
                () => getNotifications()
            );
    }

    /* https://stackoverflow.com/a/34149721 */
    function dateToEpoch(date) {
        return Math.round(new Date(date).getTime() / 1000.0);
    }

    /* https://stackoverflow.com/a/34149721 */
    function epochToDate(epoch) {
        if (epoch < 10000000000) {
            epoch *= 1000;
        }

        epoch = epoch + new Date().getTimezoneOffset() * -1;

        return new Date(epoch).toLocaleString();
    }

    useEffect(() => getEntry(), []);
    useEffect(getNotifications, []);

    const episodeOptions = [];

    for (let i = 0; i < entry.episodes; i++) {
        episodeOptions.push(i + 1);
    }

    return (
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

            <h1>{entry.name}</h1>
            <span>
                <b>Company: </b>
                <a
                    href={
                        entry.company
                            ? `/profile/${entry.company.username}`
                            : '#'
                    }
                >
                    {entry.company && entry.company.name}
                </a>
            </span>
            <br />
            <span>
                <b>Release Year:</b> {entry.release_year}
            </span>
            <br />
            <span>
                <b>Duration:</b> {entry.duration} mins
            </span>
            <br />
            {entry.seasons && (
                <>
                    <span>
                        <b>Seasons:</b> {entry.seasons}
                    </span>
                    <br />
                </>
            )}
            {entry.episodes && (
                <>
                    <span>
                        <b>Episodes:</b> {entry.episodes}
                    </span>
                    <br />
                </>
            )}
            <p>
                <b>Summary</b>
                <br />
                {entry.description}
            </p>
            <span style={{ fontWeight: 'bold' }}>Genres: </span>
            {entry.categories &&
                entry.categories.map((category, i) => (
                    <>
                        <a href={`/search?g[]=${category.id}`}>
                            {category.name}
                        </a>
                        {i + 1 < entry.categories.length && <>, </>}
                    </>
                ))}
            <br />
            <br />
            <span style={{ fontWeight: 'bold' }}>Contributors</span>
            {entry.contributors &&
                entry.contributors.map(contributor => (
                    <div>
                        <span>{contributor.type}: </span>
                        <a href={`/search?c[]=${contributor.id}`}>
                            {contributor.name}
                        </a>
                    </div>
                ))}
            <br />
            {authKey && (
                <>
                    {entry.favourite ? (
                        <button onClick={() => removeFavourite()}>
                            Remove from favourites
                        </button>
                    ) : (
                        <button onClick={() => addFavourite()}>
                            Add to favourites
                        </button>
                    )}
                    <div>
                        <b>Your Notifications</b>
                        <br />
                        <div>
                            <input
                                onChange={({ target: { value } }) =>
                                    setDateInput({
                                        ...dateInput,
                                        ...{ date: value },
                                    })
                                }
                                type={'date'}
                                value={dateInput.date}
                            />
                            <input
                                onChange={({ target: { value } }) =>
                                    setDateInput({
                                        ...dateInput,
                                        ...{ time: value },
                                    })
                                }
                                type={'time'}
                                value={dateInput.time}
                            />

                            <button onClick={addToWatch}>
                                Add To Watch Notification
                            </button>
                        </div>
                        {notifications.map((notification, i) => (
                            <div key={notification.id}>
                                <span>{i + 1}. </span>
                                <span>
                                    {epochToDate(notification.watch_date)}
                                </span>
                                <button
                                    onClick={() =>
                                        deleteNotification(notification.id)
                                    }
                                >
                                    Remove
                                </button>
                            </div>
                        ))}
                    </div>
                </>
            )}
            <div>
                <h3>Comments</h3>
                {entry.episodes && (
                    <div>
                        <span style={{ fontWeight: 'bold' }}>Episode</span>
                        <br />
                        <button
                            onClick={() => {
                                if (episode > 1) {
                                    fetchComments(episode - 1);
                                } else {
                                    fetchComments(entry.episodes);
                                }
                            }}
                        >
                            &lt;
                        </button>
                        <select
                            defaultValue={episode}
                            onChange={({ target: { value } }) =>
                                fetchComments(value)
                            }
                        >
                            {episodeOptions.map(i =>
                                i === episode ? (
                                    <option value={i} selected>
                                        {i}
                                    </option>
                                ) : (
                                    <option value={i}>{i}</option>
                                )
                            )}
                        </select>
                        <button
                            onClick={() => {
                                if (episode < entry.episodes) {
                                    fetchComments(episode + 1);
                                } else {
                                    fetchComments(1);
                                }
                            }}
                        >
                            &gt;
                        </button>
                    </div>
                )}
                <div>
                    <span style={{ fontWeight: 'bold' }}>Leave a comment:</span>
                    <br />
                    <div>
                        <label htmlFor={'rating'}>Rating</label>
                        <br />
                        <input
                            id={'rating'}
                            type={'number'}
                            step={'0.1'}
                            min={0}
                            max={10}
                            value={comment.rating}
                            onChange={({ target: { value } }) => {
                                setComment({
                                    ...comment,
                                    ...{ rating: value },
                                });
                            }}
                        />
                    </div>

                    <div>
                        <label htmlFor={'comment'}>Comment</label>
                        <br />
                        <textarea
                            id={'comment'}
                            value={comment.comment}
                            onChange={({ target: { value } }) => {
                                setComment({
                                    ...comment,
                                    ...{ comment: value },
                                });
                            }}
                            rows={5}
                            cols={100}
                        />
                    </div>
                    <button onClick={postComment}>Post</button>
                </div>
                <div>
                    {comments.map((comment, i) => (
                        <div>
                            <a
                                style={{ fontWeight: 'bold' }}
                                key={comment.user.id}
                                href={`/profile/${comment.user.username}`}
                            >
                                {comment.user.username}
                            </a>
                            <br />
                            {!comment.edit ? (
                                <span>Rating: {comment.rating}</span>
                            ) : (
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
                            )}
                            <br />
                            {!comment.edit ? (
                                <div>
                                    {comment.comment.split('\n').map(c => (
                                        <p>{c}</p>
                                    ))}
                                </div>
                            ) : (
                                <textarea
                                    onChange={({ target: { value } }) =>
                                        updateComment('comment', i, value)
                                    }
                                    rows={10}
                                    cols={100}
                                >
                                    {comment.comment}
                                </textarea>
                            )}
                            <br />
                            {comment.you && (
                                <div>
                                    {!comment.edit ? (
                                        <button
                                            onClick={() =>
                                                updateComment('edit', i, true)
                                            }
                                        >
                                            Edit
                                        </button>
                                    ) : (
                                        <>
                                            <button
                                                onClick={() => patchComment(i)}
                                            >
                                                Submit
                                            </button>
                                            <button
                                                onClick={() => {
                                                    updateComment(
                                                        'edit',
                                                        i,
                                                        false
                                                    );
                                                    fetchComments(episode);
                                                }}
                                            >
                                                Cancel
                                            </button>
                                        </>
                                    )}
                                    <button onClick={() => deleteComment(i)}>
                                        Delete
                                    </button>
                                </div>
                            )}
                        </div>
                    ))}
                </div>
            </div>
        </div>
    );
}

export default Home;
