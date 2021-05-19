import React, { useEffect, useState } from 'react';
import { useParams } from 'react-router-dom';
import AxiosInstanceAuth, { AxiosInstance } from '../Utils/AxiosInstance';

import ApiMap from '../Utils/ApiMap';

function Home() {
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

    const { id } = useParams();

    function setErrorMessage(type, message) {
        setErrorMessages({
            ...errorMessages,
            ...{
                [type]: message,
            },
        });
    }

    useEffect(() => {
        let route = ApiMap.getEntryById;

        AxiosInstance()
            .get(route, {
                params: {
                    id,
                },
            })
            .then(response => {
                setErrorMessage('entry', '');
                let data = response.data;

                setEntry(data);

                route = ApiMap.getCommentsById;

                const episode = response.data.episodes ? 1 : null;
                fetchComments(episode);
            });
    }, []);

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
            .get(route, { params })
            .then(
                response => {
                    setErrorMessage('comments', '');
                    setComments(response.data);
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
            .post(route, data)
            .then(
                response => {
                    setComment({ rating: null, comment: '' });
                    fetchComments(episode);
                    setErrorMessage('comment', '');
                },
                () => setErrorMessage('comment', 'Could not post comment.')
            );
    }

    const episodeOptions = [];
    for (let i = 0; i < entry.episodes; i++) {
        episodeOptions.push(i + 1);
    }

    return (
        <div>
            {Object.values(errorMessages).map((errorMessage, i) => (
                <>
                    <span key={i} style={{ color: 'red' }}>
                        {errorMessage}
                    </span>
                    <br />
                </>
            ))}

            <h1>{entry.name}</h1>
            {/*<span>{entry.company.name}</span>*/}
            <span>Release Year: {entry.release_year}</span>
            <br />
            <span>Duration: {entry.duration} mins</span>
            <br />
            {entry.seasons && (
                <>
                    <span>Seasons: {entry.seasons}</span>
                    <br />
                </>
            )}
            {entry.episodes && (
                <>
                    <span>Episodes: {entry.episodes}</span>
                    <br />
                </>
            )}
            <p>{entry.description}</p>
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
                        <textarea
                            id={'comment'}
                            value={comment.comment}
                            onChange={({ target: { value } }) => {
                                setComment({
                                    ...comment,
                                    ...{ comment: value },
                                });
                            }}
                        />
                    </div>
                    <button onClick={postComment}>Post</button>
                </div>
                <div>
                    {comments.map(comment => (
                        <div>
                            <span
                                style={{ fontWeight: 'bold' }}
                                key={comment.user.id}
                            >
                                {comment.user.username}
                            </span>
                            <br />
                            <span>Rating: {comment.rating}</span>
                            <p>{comment.comment}</p>
                        </div>
                    ))}
                </div>
            </div>
        </div>
    );
}

export default Home;
