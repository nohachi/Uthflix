import React, { useEffect, useState } from 'react';
import { useParams } from 'react-router-dom';
import AxiosInstanceAuth, { AxiosInstance } from '../utils/AxiosInstance';

import ApiMap from '../utils/ApiMap';

function Home() {
    const { id } = useParams();
    const [entry, setEntry] = useState({});

    const [comments, setComments] = useState([]);

    const [episode, setEpisode] = useState();

    const [comment, setComment] = useState({
        rating: null,
        comment: '',
    });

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
            ...{ episode, entry_id: id },
        };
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
    const episodeOptions = [];

    for (let i = 0; i < entry.episodes; i++) {
        episodeOptions.push(i + 1);
    }
    function updateComment(prop, index, value) {
        let newComments = [...comments];
        newComments[index] = {
            ...newComments[index],
            [prop]: value,
        };
        setComments(newComments);
    }

    useEffect(() => getEntry(), []);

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
            {/*<span>{entry.company.name}</span>*/}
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
                            <span
                                style={{ fontWeight: 'bold' }}
                                key={comment.user.id}
                            >
                                {comment.user.username}
                            </span>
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
